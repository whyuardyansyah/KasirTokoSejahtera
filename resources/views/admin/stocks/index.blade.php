@extends('layouts.admin')

@section('title', 'Manajemen Stok')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Stok</h1>
            <p class="page-subtitle">Riwayat stok masuk, keluar, dan penyesuaian</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.stocks.create') }}" class="btn btn-primary">Catat Stok</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.stocks.index') }}" class="filter-bar">
        <div class="field">
            <label for="product_id">Produk</label>
            <select id="product_id" name="product_id" class="select">
                <option value="">Semua produk</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected((string) $productId === (string) $product->id)>
                        {{ $product->product_code }} — {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field narrow">
            <label for="type">Jenis</label>
            <select id="type" name="type" class="select">
                <option value="">Semua jenis</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('admin.stocks.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th class="num">Qty</th>
                        <th>Catatan</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-muted nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="primary-cell">{{ $log->product?->name }}</div>
                                <div class="sub-cell mono">{{ $log->product?->product_code }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $log->type === 'in' ? 'badge-success' : ($log->type === 'out' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $types[$log->type] ?? $log->type }}
                                </span>
                            </td>
                            <td class="num">
                                <span class="{{ $log->type === 'in' ? 'text-success' : ($log->type === 'out' ? 'text-danger' : 'text-warning') }}">
                                    {{ qty_label($log->type, $log->qty) }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $log->note ?: '—' }}</td>
                            <td>{{ $log->user?->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><div class="empty-state">Belum ada pergerakan stok tercatat.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $logs])
    </div>
@endsection
