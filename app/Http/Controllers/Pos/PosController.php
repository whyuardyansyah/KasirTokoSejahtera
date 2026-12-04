<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    /**
     * Show the cashier point-of-sale screen.
     */
    public function index(): View
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->limit(120)
            ->get();

        $summary = $this->cart->summary();

        return view('pos.index', compact('products', 'summary'));
    }

    /**
     * Live search for products by name or code.
     */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q'));

        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('product_code', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->limit(24)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'code' => $product->product_code,
                'name' => $product->name,
                'category' => $product->category?->name,
                'price' => (float) $product->sell_price,
                'price_formatted' => $this->cart->money($product->sell_price),
                'stock' => (int) $product->stock,
            ]);

        return response()->json(['products' => $products]);
    }

    public function addToCart(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['sometimes', 'integer', 'min:1'],
        ]);

        $this->cart->add((int) $data['product_id'], (int) ($data['qty'] ?? 1));

        return $this->cartResponse('Produk ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, int $product): JsonResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $this->cart->update($product, (int) $data['qty']);

        return $this->cartResponse('Jumlah produk diperbarui.');
    }

    public function removeFromCart(int $product): JsonResponse
    {
        $this->cart->remove($product);

        return $this->cartResponse('Produk dihapus dari keranjang.');
    }

    public function clearCart(): JsonResponse
    {
        $this->cart->clear();

        return $this->cartResponse('Keranjang dikosongkan.');
    }

    /**
     * Persist the sale and deduct stock atomically.
     */
    public function checkout(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pay_amount' => ['required', 'numeric', 'min:0'],
        ], [
            'pay_amount.required' => 'Uang tunai diterima wajib diisi.',
            'pay_amount.numeric' => 'Uang tunai diterima harus berupa angka.',
        ]);

        $summary = $this->cart->summary();

        if (empty($summary['items'])) {
            return response()->json(['message' => 'Keranjang masih kosong.'], 422);
        }

        try {
            $transaction = DB::transaction(function () use ($summary, $data) {
                $products = Product::whereIn('id', collect($summary['items'])->pluck('id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $lines = [];
                $total = 0.0;

                foreach ($summary['items'] as $item) {
                    $product = $products->get($item['id']);

                    if (! $product) {
                        throw ValidationException::withMessages([
                            'cart' => "Produk {$item['name']} tidak ditemukan.",
                        ]);
                    }

                    if ($item['qty'] > $product->stock) {
                        throw ValidationException::withMessages([
                            'cart' => "Stok {$product->name} tersisa {$product->stock}.",
                        ]);
                    }

                    $subtotal = round((float) $product->sell_price * $item['qty'], 2);

                    $lines[] = [
                        'product_id' => $product->id,
                        'qty' => $item['qty'],
                        'buy_price_at_sale' => $product->buy_price,
                        'price_at_sale' => $product->sell_price,
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                }

                $total = round($total, 2);
                $pay = round((float) $data['pay_amount'], 2);

                if ($pay < $total) {
                    throw ValidationException::withMessages([
                        'pay_amount' => 'Uang diterima kurang dari total tagihan.',
                    ]);
                }

                $transaction = Transaction::create([
                    'invoice_number' => $this->nextInvoiceNumber(),
                    'user_id' => auth()->id(),
                    'total_amount' => $total,
                    'pay_amount' => $pay,
                    'change_amount' => round($pay - $total, 2),
                ]);

                $transaction->details()->createMany($lines);

                foreach ($lines as $line) {
                    Product::whereKey($line['product_id'])->decrement('stock', $line['qty']);
                }

                return $transaction;
            });
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => $exception->validator->errors()->first(),
                'errors' => $exception->errors(),
            ], 422);
        }

        $this->cart->clear();

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'invoice_number' => $transaction->invoice_number,
            'change_amount' => (float) $transaction->change_amount,
            'change_formatted' => $this->cart->money($transaction->change_amount),
            'receipt_url' => route('pos.receipt', $transaction->invoice_number),
        ]);
    }

    private function cartResponse(string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'cart' => $this->cart->summary(),
        ]);
    }

    /**
     * Generate INV-YYYYMMDD-XXXX, incrementing per day.
     */
    private function nextInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';

        $last = Transaction::where('invoice_number', 'like', $prefix.'%')
            ->orderByDesc('invoice_number')
            ->lockForUpdate()
            ->value('invoice_number');

        $sequence = $last ? ((int) substr($last, -4)) + 1 : 1;

        do {
            $invoice = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Transaction::where('invoice_number', $invoice)->exists());

        return $invoice;
    }
}
