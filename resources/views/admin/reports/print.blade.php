<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="print-page">
        <div class="print-toolbar no-print">
            <a href="{{ route('admin.reports.index', request()->only(['start_date', 'end_date', 'user_id'])) }}"
               class="btn btn-secondary">Kembali</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>

        <div class="print-head">
            <div>
                <div class="print-store">{{ config('app.name') }}</div>
                <div class="print-doc-title">Laporan Penjualan &amp; Laba</div>
            </div>
            <div class="print-meta">
                <div>Periode: {{ $start->format('d/m/Y') }} — {{ $end->format('d/m/Y') }}</div>
                <div>Kasir: {{ $kasir?->name ?? 'Semua kasir' }}</div>
                <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <div class="print-summary">
            <div class="print-summary-cell">
                <div class="print-summary-label">Total Omzet</div>
                <div class="print-summary-value">{{ rupiah($omzet) }}</div>
            </div>
            <div class="print-summary-cell">
                <div class="print-summary-label">Total Modal</div>
                <div class="print-summary-value">{{ rupiah($modal) }}</div>
            </div>
            <div class="print-summary-cell">
                <div class="print-summary-label">Laba Bersih</div>
                <div class="print-summary-value">{{ rupiah($profit) }}</div>
            </div>
        </div>

        <table class="print-table">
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
                        <td>{{ $transaction->invoice_number }}</td>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->user?->name }}</td>
                        <td class="num">{{ $transaction->details->count() }}</td>
                        <td class="num">{{ rupiah($transaction->total_amount) }}</td>
                        <td class="num">{{ rupiah($transactionModal) }}</td>
                        <td class="num">{{ rupiah($transactionProfit) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 18px;">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">Total ({{ $transactions->count() }} transaksi)</td>
                    <td class="num">{{ rupiah($omzet) }}</td>
                    <td class="num">{{ rupiah($modal) }}</td>
                    <td class="num">{{ rupiah($profit) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="print-footer">
            <div>Laporan dibuat otomatis oleh sistem {{ config('app.name') }}.</div>
            <div>Halaman 1</div>
        </div>
    </div>

    @if (request('autoprint'))
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @endif
</body>
</html>
