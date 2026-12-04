@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Kategori</h1>
            <p class="page-subtitle">{{ number_format($categories->total(), 0, ',', '.') }} kategori terdaftar</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 48px;">#</th>
                        <th>Nama Kategori</th>
                        <th class="num">Produk</th>
                        <th>Dibuat</th>
                        <th class="text-right" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="text-muted mono">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="primary-cell">{{ $category->name }}</td>
                            <td class="num">{{ $category->products_count }}</td>
                            <td class="text-muted">{{ $category->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn-link">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          class="inline-form"
                                          onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-link danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty-state">Belum ada kategori. Tambahkan kategori pertama.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $categories])
    </div>
@endsection
