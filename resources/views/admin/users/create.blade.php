@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Pengguna</h1>
            <p class="page-subtitle">Buat akun admin atau kasir baru</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                @include('admin.users._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Akun</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
