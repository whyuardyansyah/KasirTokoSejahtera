@extends('layouts.pos')

@section('title', 'Kasir')

@section('content')
    <div class="pos-grid">
        <section class="pos-catalog" aria-label="Katalog produk">
            <div class="catalog-toolbar">
                <div class="catalog-search">
                    <label class="sr-only" for="product-search">Cari produk</label>
                    <input type="text" id="product-search" class="input" autocomplete="off"
                           placeholder="Cari nama atau kode barang…">
                </div>
                <span class="search-hint">F2 cari · Enter tambah teratas</span>
            </div>

            <div class="catalog-scroll">
                <table class="table" id="product-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="num">Harga</th>
                            <th class="num">Stok</th>
                            <th class="text-right" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="product-rows">
                        @forelse ($products as $product)
                            <tr data-product-id="{{ $product->id }}">
                                <td class="mono">{{ $product->product_code }}</td>
                                <td class="primary-cell">{{ $product->name }}</td>
                                <td class="text-muted">{{ $product->category?->name }}</td>
                                <td class="num">{{ rupiah($product->sell_price) }}</td>
                                <td class="num">
                                    <span class="stock-pill {{ $product->stock <= $product->min_stock ? 'low' : '' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <button type="button" class="btn btn-secondary btn-small js-add"
                                            data-product-id="{{ $product->id }}">+ Tambah</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"><div class="empty-state">Belum ada produk berstok.</div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="pos-cart" aria-label="Keranjang belanja">
            <div class="cart-head">
                <h2>Keranjang</h2>
                <div class="cart-head-meta">
                    <span class="cart-count" id="cart-count">{{ $summary['item_count'] }} item</span>
                    <button type="button" class="btn-link danger" id="cart-clear">Kosongkan</button>
                </div>
            </div>

            <div class="cart-items" id="cart-items"></div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Total kuantitas</span>
                    <span class="numeric" id="cart-qty">{{ $summary['total_qty'] }}</span>
                </div>
                <div class="summary-row total">
                    <span>Total Tagihan</span>
                    <span class="summary-value" id="cart-total">{{ $summary['total_formatted'] }}</span>
                </div>

                <div class="cash-field">
                    <label class="eyebrow" for="pay-amount">Uang Tunai Diterima</label>
                    <input type="number" id="pay-amount" class="input" min="0" step="100"
                           inputmode="numeric" placeholder="0">
                </div>

                <div class="quick-cash">
                    <button type="button" class="btn btn-secondary" data-cash="exact">Uang Pas</button>
                    <button type="button" class="btn btn-secondary" data-cash="50000">Rp 50.000</button>
                    <button type="button" class="btn btn-secondary" data-cash="100000">Rp 100.000</button>
                </div>

                <div class="change-row" id="change-row">
                    <span>Kembalian</span>
                    <span class="change-value" id="change-amount">Rp 0</span>
                </div>

                <button type="button" class="btn btn-primary btn-block pos-checkout" id="checkout-btn" disabled>
                    Simpan &amp; Cetak Struk <span class="mono">F8</span>
                </button>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        window.POS_CONFIG = {
            endpoints: {
                search: @json(route('pos.products.search')),
                add: @json(route('pos.cart.add')),
                update: @json(route('pos.cart.update', ['product' => '__ID__'])),
                remove: @json(route('pos.cart.remove', ['product' => '__ID__'])),
                clear: @json(route('pos.cart.clear')),
                checkout: @json(route('pos.checkout'))
            },
            initialCart: @json($summary)
        };
    </script>
    <script src="{{ asset('js/pos.js') }}"></script>
@endpush
