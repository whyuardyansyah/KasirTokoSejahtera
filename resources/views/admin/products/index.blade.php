@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Produk</h1>
            <p class="page-subtitle">{{ number_format($products->total(), 0, ',', '.') }} produk terdaftar</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="filter-bar">
        <div class="field">
            <label for="q">Cari Produk</label>
            <input type="text" id="q" name="q" class="input" value="{{ $search }}"
                   placeholder="Nama atau kode barang">
        </div>
        <div class="field narrow">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" class="select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="num">Harga Beli</th>
                        <th class="num">Harga Jual</th>
                        <th class="num">Stok</th>
                        <th class="text-right" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="mono">{{ $product->product_code }}</td>
                            <td class="primary-cell">{{ $product->name }}</td>
                            <td class="text-muted">{{ $product->category?->name }}</td>
                            <td class="num">{{ rupiah($product->buy_price) }}</td>
                            <td class="num">{{ rupiah($product->sell_price) }}</td>
                            <td class="num">
                                <span class="stock-pill {{ $product->stock <= $product->min_stock ? 'low' : '' }}">
                                    {{ $product->stock }}
                                </span>
                                <div class="sub-cell">min {{ $product->min_stock }}</div>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-link">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          class="inline-form"
                                          onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-link danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><div class="empty-state">Tidak ada produk yang cocok dengan pencarian.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $products])
    </div>
@endsection
