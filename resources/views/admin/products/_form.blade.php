@php($editing = isset($product))

<div class="form-grid">
    <div class="field">
        <label for="product_code">Kode Barang <span class="optional">(opsional)</span></label>
        <input type="text" id="product_code" name="product_code"
               class="input mono @error('product_code') is-invalid @enderror"
               value="{{ old('product_code', $product->product_code ?? '') }}"
               placeholder="BRG-001" maxlength="50">
        <span class="field-hint">Kosongkan untuk dibuat otomatis (BRG-xxx).</span>
        @error('product_code')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="name">Nama Produk</label>
        <input type="text" id="name" name="name"
               class="input @error('name') is-invalid @enderror"
               value="{{ old('name', $product->name ?? '') }}" maxlength="150" required>
        @error('name')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id"
                class="select @error('category_id') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="buy_price">Harga Beli / Modal</label>
        <input type="number" id="buy_price" name="buy_price"
               class="input @error('buy_price') is-invalid @enderror"
               value="{{ old('buy_price', $product->buy_price ?? '') }}"
               min="0" step="1" required>
        @error('buy_price')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="sell_price">Harga Jual</label>
        <input type="number" id="sell_price" name="sell_price"
               class="input @error('sell_price') is-invalid @enderror"
               value="{{ old('sell_price', $product->sell_price ?? '') }}"
               min="0" step="1" required>
        @error('sell_price')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="stock">Stok</label>
        <input type="number" id="stock" name="stock"
               class="input @error('stock') is-invalid @enderror"
               value="{{ old('stock', $product->stock ?? 0) }}"
               min="0" step="1" required>
        @error('stock')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="min_stock">Batas Minimum Stok</label>
        <input type="number" id="min_stock" name="min_stock"
               class="input @error('min_stock') is-invalid @enderror"
               value="{{ old('min_stock', $product->min_stock ?? 5) }}"
               min="0" step="1" required>
        <span class="field-hint">Peringatan muncul saat stok &le; nilai ini.</span>
        @error('min_stock')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>
