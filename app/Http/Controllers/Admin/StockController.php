<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockController extends Controller
{
    public const TYPES = [
        'in' => 'Stok Masuk',
        'out' => 'Stok Keluar / Rusak',
        'adjustment' => 'Penyesuaian / Opname',
    ];

    public function index(Request $request): View
    {
        $productId = $request->query('product_id');
        $type = $request->query('type');

        $logs = StockLog::with(['product', 'user'])
            ->when($productId, fn ($query) => $query->where('product_id', $productId))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $products = Product::orderBy('name')->get(['id', 'name', 'product_code', 'stock']);
        $types = self::TYPES;

        return view('admin.stocks.index', compact('logs', 'products', 'types', 'productId', 'type'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get(['id', 'name', 'product_code', 'stock']);
        $types = self::TYPES;

        return view('admin.stocks.create', compact('products', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out,adjustment'],
            'qty' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak valid.',
            'type.required' => 'Jenis pergerakan stok wajib dipilih.',
            'qty.required' => 'Jumlah wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa bilangan bulat.',
            'qty.min' => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $qty = (int) $data['qty'];

            $newStock = match ($data['type']) {
                'in' => $product->stock + $qty,
                'out' => $product->stock - $qty,
                'adjustment' => $qty,
            };

            if ($newStock < 0) {
                throw ValidationException::withMessages([
                    'qty' => "Stok tidak mencukupi. Stok tersedia: {$product->stock}.",
                ]);
            }

            StockLog::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => $data['type'],
                'qty' => $qty,
                'note' => $data['note'] ?: ($data['type'] === 'adjustment' ? 'Opname stok' : null),
            ]);

            $product->update(['stock' => $newStock]);
        });

        return redirect()
            ->route('admin.stocks.index')
            ->with('success', 'Pergerakan stok berhasil dicatat.');
    }
}
