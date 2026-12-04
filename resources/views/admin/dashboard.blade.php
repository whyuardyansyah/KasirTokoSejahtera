@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Ringkasan operasional toko — {{ now()->format('d/m/Y') }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Lihat Laporan</a>
            <a href="{{ route('admin.stocks.create') }}" class="btn btn-primary">Catat Stok</a>
        </div>
    </div>

    <div class="grid-4">
        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Pendapatan Hari Ini</span>
                <span class="metric-index">01</span>
            </div>
            <div class="metric-value">{{ rupiah($revenueToday) }}</div>
            <div class="metric-foot">Total omzet transaksi hari berjalan</div>
        </div>

        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Pendapatan Bulan Ini</span>
                <span class="metric-index">02</span>
            </div>
            <div class="metric-value">{{ rupiah($revenueMonth) }}</div>
            <div class="metric-foot">Akumulasi {{ now()->format('F Y') }}</div>
        </div>

        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Transaksi Hari Ini</span>
                <span class="metric-index">03</span>
            </div>
            <div class="metric-value">{{ number_format($transactionsToday, 0, ',', '.') }}</div>
            <div class="metric-foot">Jumlah struk yang tercatat</div>
        </div>

        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Laba Bersih Hari Ini</span>
                <span class="metric-index">04</span>
            </div>
            <div class="metric-value">{{ rupiah($profitToday) }}</div>
            <div class="metric-foot">Harga jual dikurangi harga modal</div>
        </div>
    </div>

    <div class="grid-2 section-gap">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Produk Terlaris</div>
                    <div class="card-subtitle">Top 5 berdasarkan kuantitas terjual</div>
                </div>
            </div>
            <div class="table-wrap">
                <table class="table table-compact">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Produk</th>
                            <th class="num">Qty</th>
                            <th class="num">Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topProducts as $item)
                            <tr>
                                <td class="text-muted mono">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="primary-cell">{{ $item->product?->name ?? 'Produk dihapus' }}</div>
                                    <div class="sub-cell mono">{{ $item->product?->product_code }}</div>
                                </td>
                                <td class="num">{{ number_format($item->total_qty, 0, ',', '.') }}</td>
                                <td class="num">{{ rupiah($item->total_sales) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"><div class="empty-state">Belum ada penjualan.</div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Stok Menipis</div>
                    <div class="card-subtitle">Stok &le; batas minimum</div>
                </div>
                <a href="{{ route('admin.stocks.create') }}" class="btn btn-secondary btn-small">Catat Stok</a>
            </div>
            <div class="table-wrap">
                <table class="table table-compact">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="num">Stok</th>
                            <th class="num">Minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr>
                                <td>
                                    <div class="primary-cell">{{ $product->name }}</div>
                                    <div class="sub-cell mono">{{ $product->product_code }} · {{ $product->category?->name }}</div>
                                </td>
                                <td class="num"><span class="badge badge-warning">{{ $product->stock }}</span></td>
                                <td class="num text-muted">{{ $product->min_stock }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"><div class="empty-state">Semua stok aman.</div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card section-gap">
        <div class="card-header">
            <div>
                <div class="card-title">Transaksi Terbaru</div>
                <div class="card-subtitle">5 transaksi terakhir dari semua kasir</div>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-small">Selengkapnya</a>
        </div>
        <div class="table-wrap">
            <table class="table table-compact">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Waktu</th>
                        <th>Kasir</th>
                        <th class="num">Total</th>
                        <th class="num">Tunai</th>
                        <th class="num">Kembalian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentTransactions as $transaction)
                        <tr>
                            <td class="mono">{{ $transaction->invoice_number }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->user?->name }}</td>
                            <td class="num">{{ rupiah($transaction->total_amount) }}</td>
                            <td class="num">{{ rupiah($transaction->pay_amount) }}</td>
                            <td class="num">{{ rupiah($transaction->change_amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><div class="empty-state">Belum ada transaksi.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
