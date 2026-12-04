@extends('layouts.pos')

@section('title', 'Riwayat Hari Ini')

@section('main-class', 'scrollable')

@section('content')
    <div class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Riwayat Transaksi Hari Ini</h1>
                <p class="page-subtitle">{{ now()->format('d/m/Y') }} — {{ auth()->user()->name }}</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('pos.index') }}" class="btn btn-primary">Kembali ke Kasir</a>
            </div>
        </div>

        <div class="summary-strip">
            <div class="item">
                <span class="summary-label">Jumlah Transaksi</span>
                <span class="summary-value">{{ number_format($transactions->count(), 0, ',', '.') }}</span>
            </div>
            <div class="item">
                <span class="summary-label">Total Penjualan</span>
                <span class="summary-value">{{ rupiah($totalSales) }}</span>
            </div>
            <div class="item">
                <span class="summary-label">Tunai Diterima</span>
                <span class="summary-value">{{ rupiah($totalCash) }}</span>
            </div>
            <div class="item">
                <span class="summary-label">Total Kembalian</span>
                <span class="summary-value">{{ rupiah($totalChange) }}</span>
            </div>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Waktu</th>
                            <th class="num">Item</th>
                            <th class="num">Total</th>
                            <th class="num">Tunai</th>
                            <th class="num">Kembalian</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td class="mono">{{ $transaction->invoice_number }}</td>
                                <td class="nowrap">{{ $transaction->created_at->format('H:i') }}</td>
                                <td class="num">{{ $transaction->details_count }}</td>
                                <td class="num">{{ rupiah($transaction->total_amount) }}</td>
                                <td class="num">{{ rupiah($transaction->pay_amount) }}</td>
                                <td class="num">{{ rupiah($transaction->change_amount) }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('pos.receipt', $transaction->invoice_number) }}"
                                           class="btn-link" target="_blank" rel="noopener">Struk</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"><div class="empty-state">Belum ada transaksi hari ini.</div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
