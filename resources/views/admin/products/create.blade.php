@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Produk</h1>
            <p class="page-subtitle">Lengkapi data barang dan harga</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.store') }}">
                @csrf
                @include('admin.products._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
