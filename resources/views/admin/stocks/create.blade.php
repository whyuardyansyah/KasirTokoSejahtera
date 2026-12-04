@extends('layouts.admin')

@section('title', 'Catat Stok')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Catat Pergerakan Stok</h1>
            <p class="page-subtitle">Stok masuk, keluar, atau penyesuaian opname</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.stocks.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.stocks.store') }}">
                @csrf

                <div class="form-grid">
                    <div class="field span-2">
                        <label for="product_id">Produk</label>
                        <select id="product_id" name="product_id"
                                class="select @error('product_id') is-invalid @enderror" required>
                            <option value="">Pilih produk</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    @selected((string) old('product_id') === (string) $product->id)>
                                    {{ $product->product_code }} — {{ $product->name }} (stok: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="type">Jenis Pergerakan</label>
                        <select id="type" name="type"
                                class="select @error('type') is-invalid @enderror" required>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="qty">Jumlah</label>
                        <input type="number" id="qty" name="qty"
                               class="input @error('qty') is-invalid @enderror"
                               value="{{ old('qty') }}" min="1" step="1" required>
                        @error('qty')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field span-2">
                        <label for="note">Catatan <span class="optional">(opsional)</span></label>
                        <input type="text" id="note" name="note"
                               class="input @error('note') is-invalid @enderror"
                               value="{{ old('note') }}" maxlength="255"
                               placeholder="Contoh: Kiriman supplier, barang rusak, hasil opname">
                        @error('note')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="muted-note section-gap">
                    <strong>Cara kerja:</strong>
                    <span class="text-secondary">
                        <em>Stok Masuk</em> menambah stok, <em>Stok Keluar / Rusak</em> mengurangi stok,
                        <em>Penyesuaian / Opname</em> menetapkan stok menjadi jumlah yang diinput.
                    </span>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Pergerakan</button>
                    <a href="{{ route('admin.stocks.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
