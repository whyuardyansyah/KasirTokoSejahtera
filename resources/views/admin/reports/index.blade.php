@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Laporan Penjualan &amp; Laba</h1>
            <p class="page-subtitle">Rekap transaksi seluruh kasir berdasarkan periode</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.reports.print', request()->only(['start_date', 'end_date', 'user_id'])) }}"
               class="btn btn-secondary" target="_blank" rel="noopener">Cetak / PDF</a>
            <a href="{{ route('admin.reports.export', request()->only(['start_date', 'end_date', 'user_id'])) }}"
               class="btn btn-secondary">Ekspor CSV</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-bar">
        <div class="field">
            <label for="start_date">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" class="input" value="{{ $startDate }}">
        </div>
        <div class="field">
            <label for="end_date">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" class="input" value="{{ $endDate }}">
        </div>
        <div class="field">
            <label for="user_id">Kasir</label>
            <select id="user_id" name="user_id" class="select">
                <option value="">Semua kasir</option>
                @foreach ($kasirs as $kasir)
                    <option value="{{ $kasir->id }}" @selected((string) $userId === (string) $kasir->id)>
                        {{ $kasir->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="grid-3">
        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Total Omzet</span>
                <span class="metric-index">01</span>
            </div>
            <div class="metric-value">{{ rupiah($omzet) }}</div>
            <div class="metric-foot">{{ $startDate }} s/d {{ $endDate }}</div>
        </div>

        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Total Modal</span>
                <span class="metric-index">02</span>
            </div>
            <div class="metric-value">{{ rupiah($modal) }}</div>
            <div class="metric-foot">Harga beli saat transaksi</div>
        </div>

        <div class="metric">
            <div class="metric-top">
                <span class="metric-label">Laba Bersih</span>
                <span class="metric-index">03</span>
            </div>
            <div class="metric-value {{ $profit < 0 ? 'text-danger' : 'text-success' }}">{{ rupiah($profit) }}</div>
            <div class="metric-foot">Omzet dikurangi modal</div>
        </div>
    </div>

    <div class="card section-gap">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th class="num">Item</th>
                        <th class="num">Omzet</th>
                        <th class="num">Modal</th>
                        <th class="num">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @php
                            $transactionModal = $transaction->details->sum(
                                fn ($detail) => (float) $detail->buy_price_at_sale * $detail->qty
                            );
                            $transactionProfit = (float) $transaction->total_amount - $transactionModal;
                        @endphp
                        <tr>
                            <td class="mono">{{ $transaction->invoice_number }}</td>
                            <td class="nowrap">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->user?->name }}</td>
                            <td class="num">{{ $transaction->details->count() }}</td>
                            <td class="num">{{ rupiah($transaction->total_amount) }}</td>
                            <td class="num">{{ rupiah($transactionModal) }}</td>
                            <td class="num {{ $transactionProfit < 0 ? 'text-danger' : 'text-success' }}">
                                {{ rupiah($transactionProfit) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><div class="empty-state">Tidak ada transaksi pada periode ini.</div></td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($transactions->isNotEmpty())
                    <tfoot>
                        <tr>
                            <td colspan="4">Total periode</td>
                            <td class="num">{{ rupiah($omzet) }}</td>
                            <td class="num">{{ rupiah($modal) }}</td>
                            <td class="num">{{ rupiah($profit) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $transactions])
    </div>
@endsection
