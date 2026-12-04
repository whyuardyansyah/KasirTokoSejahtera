<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'pos.cart';

    /**
     * Raw cart payload: [product_id => ['qty' => int]].
     *
     * @return array<int, array{qty: int}>
     */
    public function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    /**
     * Add a product to the cart, clamped to available stock.
     */
    public function add(int $productId, int $qty = 1): void
    {
        $product = Product::findOrFail($productId);
        $qty = max(1, $qty);
        $current = $this->raw()[$productId]['qty'] ?? 0;

        $this->put($product, $current + $qty);
    }

    /**
     * Set the exact quantity for a product already in the cart.
     */
    public function update(int $productId, int $qty): void
    {
        $product = Product::findOrFail($productId);
        $qty = max(1, $qty);

        $this->put($product, $qty);
    }

    /**
     * Store the quantity for a product, refusing items without stock.
     */
    private function put(Product $product, int $qty): void
    {
        if ($product->stock < 1) {
            throw ValidationException::withMessages([
                'cart' => "Stok {$product->name} sedang kosong.",
            ]);
        }

        $cart = $this->raw();
        $cart[$product->id] = ['qty' => min($qty, $product->stock)];

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);

        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Hydrate the cart with current product data.
     *
     * @return array{items: array<int, array<string, mixed>>, total: float, total_qty: int, item_count: int}
     */
    public function summary(): array
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return $this->emptySummary();
        }

        $products = Product::with('category')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0.0;
        $totalQty = 0;
        $dirty = false;

        foreach ($cart as $productId => $row) {
            $product = $products->get($productId);

            if (! $product) {
                unset($cart[$productId]);
                $dirty = true;

                continue;
            }

            $qty = (int) $row['qty'];
            $available = (int) $product->stock;

            if ($available < 1) {
                unset($cart[$productId]);
                $dirty = true;

                continue;
            }

            if ($qty > $available) {
                $qty = $available;
                $cart[$productId] = ['qty' => $qty];
                $dirty = true;
            }

            $price = (float) $product->sell_price;
            $subtotal = round($price * $qty, 2);

            $items[] = [
                'id' => $product->id,
                'code' => $product->product_code,
                'name' => $product->name,
                'category' => $product->category?->name,
                'price' => $price,
                'price_formatted' => $this->money($price),
                'qty' => $qty,
                'stock' => $available,
                'subtotal' => $subtotal,
                'subtotal_formatted' => $this->money($subtotal),
            ];

            $total += $subtotal;
            $totalQty += $qty;
        }

        if ($dirty) {
            session([self::SESSION_KEY => $cart]);
        }

        return [
            'items' => $items,
            'total' => round($total, 2),
            'total_formatted' => $this->money($total),
            'total_qty' => $totalQty,
            'item_count' => count($items),
        ];
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: float, total_formatted: string, total_qty: int, item_count: int}
     */
    private function emptySummary(): array
    {
        return [
            'items' => [],
            'total' => 0.0,
            'total_formatted' => $this->money(0),
            'total_qty' => 0,
            'item_count' => 0,
        ];
    }

    public function money(float|int|string $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }
}
