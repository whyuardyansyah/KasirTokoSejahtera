@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Kategori</h1>
            <p class="page-subtitle">Buat kelompok produk baru</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                <div class="field" style="max-width: 420px;">
                    <label for="name">Nama Kategori</label>
                    <input type="text" id="name" name="name"
                           class="input @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" maxlength="100" required autofocus>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
