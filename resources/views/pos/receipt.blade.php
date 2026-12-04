<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaction->invoice_number }} — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="receipt-page">
    <div class="receipt-toolbar no-print">
        <button type="button" class="btn btn-secondary" data-size="58">58 mm</button>
        <button type="button" class="btn btn-secondary active" data-size="80">80 mm</button>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('pos.index') }}" class="btn btn-secondary">Transaksi Baru</a>
    </div>

    <div class="receipt" id="receipt">
        <div class="receipt-head">
            <div class="receipt-store">{{ config('app.name') }}</div>
            <div class="receipt-address">Toko Internal</div>
        </div>

        <hr class="receipt-divider">

        <div class="receipt-meta">
            <div class="receipt-line">
                <span class="label">No. Invoice</span>
                <span class="value">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="receipt-line">
                <span class="label">Tanggal</span>
                <span class="value">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="receipt-line">
                <span class="label">Kasir</span>
                <span class="value">{{ $transaction->user?->name }}</span>
            </div>
        </div>

        <hr class="receipt-divider">

        <div class="receipt-items">
            @foreach ($transaction->details as $detail)
                <div class="receipt-item">
                    <div class="receipt-item-name">{{ $detail->product?->name }}</div>
                    <div class="receipt-item-line">
                        <span>{{ $detail->qty }} x {{ rupiah($detail->price_at_sale) }}</span>
                        <span>{{ rupiah($detail->subtotal) }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <hr class="receipt-divider">

        <div class="receipt-totals">
            <div class="receipt-line grand">
                <span>TOTAL</span>
                <span>{{ rupiah($transaction->total_amount) }}</span>
            </div>
            <div class="receipt-line">
                <span class="label">Tunai</span>
                <span class="value">{{ rupiah($transaction->pay_amount) }}</span>
            </div>
            <div class="receipt-line">
                <span class="label">Kembalian</span>
                <span class="value">{{ rupiah($transaction->change_amount) }}</span>
            </div>
        </div>

        <hr class="receipt-divider">

        <div class="receipt-foot">
            <div>Terima kasih telah berbelanja.</div>
            <div>Barang yang sudah dibeli tidak dapat dikembalikan.</div>
        </div>
    </div>

    <div class="receipt-actions no-print">
        <a href="{{ route('pos.history') }}" class="btn btn-ghost">Riwayat Hari Ini</a>
    </div>

    <style id="receipt-page-size">@verbatim@page { size: 80mm auto; margin: 0; }@endverbatim</style>

    @verbatim
    <script>
        (function () {
            const receipt = document.getElementById('receipt');
            const pageStyle = document.getElementById('receipt-page-size');
            const buttons = document.querySelectorAll('[data-size]');

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const size = button.getAttribute('data-size');

                    receipt.classList.toggle('receipt-58', size === '58');
                    buttons.forEach(function (item) {
                        item.classList.toggle('active', item === button);
                    });

                    pageStyle.textContent = '@page { size: ' + size + 'mm auto; margin: 0; }';
                });
            });

            if (new URLSearchParams(window.location.search).get('autoprint') === '1') {
                window.addEventListener('load', function () {
                    window.print();
                });
            }
        })();
    </script>
    @endverbatim
</body>
</html>
