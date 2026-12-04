@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Produk</h1>
            <p class="page-subtitle">{{ $product->product_code }} · {{ $product->name }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.update', $product) }}">
                @csrf
                @method('PUT')
                @include('admin.products._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                    <a href="{{ route('admin.stocks.create') }}" class="btn btn-ghost">Catat Stok</a>
                </div>
            </form>
        </div>
    </div>
@endsection
