@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Kategori</h1>
            <p class="page-subtitle">Perbarui nama kategori</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')

                <div class="field" style="max-width: 420px;">
                    <label for="name">Nama Kategori</label>
                    <input type="text" id="name" name="name"
                           class="input @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}" maxlength="100" required autofocus>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
