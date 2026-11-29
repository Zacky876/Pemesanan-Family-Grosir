@extends('user.layout.app')

@section('title', 'Konfirmasi Checkout')
@section('page_title', 'Konfirmasi Checkout')
@section('page_subtitle', 'Periksa pesanan sebelum dikirim.')

@section('content')
@vite([
    'resources/css/user/checkout.css', 
    'resources/js/user/checkout.js'
    ])

<div class="co-page">

    {{-- Pesan error ditampilkan otomatis oleh layout --}}

    <a href="{{ route('user.cart.index') }}" class="co-back">&larr; Kembali ke keranjang</a>

    <form action="{{ route('user.checkout.store') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="co-layout">

            {{-- ===== KIRI: Metode pembayaran ===== --}}
            <div>
                <section class="co-card">
                    <h2>Metode pembayaran</h2>
                    <p class="co-sub">Pilih cara membayar pesanan ini.</p>

                    <div class="co-methods">
                        <label class="co-method">
                            <input type="radio" name="payment_method" value="qris"
                                   {{ old('payment_method', 'qris') === 'qris' ? 'checked' : '' }} required>
                            <strong>QRIS</strong>
                            <span>GoPay, OVO, DANA, ShopeePay, atau mobile banking</span>
                        </label>

                        <label class="co-method">
                            <input type="radio" name="payment_method" value="cash"
                                   {{ old('payment_method') === 'cash' ? 'checked' : '' }} required>
                            <strong>Tunai di kasir</strong>
                            <span>Bayar langsung kepada kasir</span>
                        </label>
                    </div>

                    {{-- Panel QRIS --}}
                    <div class="co-panel" id="panel-qris">
                        <p class="co-merchant"><span class="co-tag">QRIS</span>Youngmart Grub</p>

                        <button type="button" class="co-qris" id="qrisOpen" aria-label="Perbesar kode QRIS">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS Youngmart">
                        </button>
                        <p class="co-hint">Ketuk gambar untuk memperbesar</p>

                        <div class="co-actions">
                            <button type="button" class="co-ghost" id="qrisOpenBtn">Perbesar QRIS</button>
                            <a href="{{ asset('images/qris.png') }}" download="qris-youngmart.png"
                               class="co-ghost">Simpan QRIS</a>
                        </div>

                        <p class="co-amount">Nominal pembayaran: Rp {{ number_format($total, 0, ',', '.') }}</p>
                        <p class="co-note">
                            Kamu bisa membayar sekarang atau nanti. Setelah pesanan dibuat,
                            unggah bukti pembayaran di halaman berikutnya agar diperiksa admin atau kasir.
                        </p>
                    </div>

                    {{-- Panel tunai --}}
                    <div class="co-panel co-panel--cash" id="panel-cash">
                        <strong>Bayar tunai di kasir</strong>
                        <p class="co-note" style="margin: 6px 0 0; max-width: none;">
                            Tunjukkan nomor transaksi kepada kasir dan bayar sebesar
                            Rp {{ number_format($total, 0, ',', '.') }}. Pesanan diproses setelah
                            pembayaran dikonfirmasi.
                        </p>
                    </div>
                </section>
            </div>

            {{-- ===== KANAN: Ringkasan ===== --}}
            <aside class="co-card co-summary">
                <div class="co-summary-head">
                    <h2>Ringkasan pesanan</h2>
                    <span class="co-count">{{ collect($items)->sum('quantity') }} pcs</span>
                </div>

                <ul class="co-items">
                    @foreach ($items as $item)
                        <li class="co-item">
                            <span class="co-item-name">
                                {{ $item['quantity'] }}x {{ $item['product']->name }}
                                <small>Rp {{ number_format($item['product']->selling_price, 0, ',', '.') }} / item</small>
                            </span>
                            <span class="co-item-price">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="co-total">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <div class="co-status">
                    <span>Status pesanan: <strong>Menunggu diproses</strong></span>
                    <span>Status pembayaran awal: <strong>Belum dibayar</strong></span>
                </div>

                <button type="submit" class="co-submit" id="checkoutSubmit">Konfirmasi pesanan</button>
                <p class="co-foot">Pesanan akan tersimpan setelah kamu menekan tombol konfirmasi.</p>
            </aside>

        </div>
    </form>

    <div class="co-lightbox" id="qrisLightbox" role="dialog" aria-label="QRIS diperbesar">
        <img src="{{ asset('images/qris.png') }}" alt="QRIS Youngmart diperbesar">
    </div>
    {{-- Modal konfirmasi pesanan (tampil di tengah layar) --}}
    <div class="co-modal" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
        <div class="co-modal-box">
            <div class="co-modal-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 7h12l-1 12H7L6 7z"/><path d="M9 7a3 3 0 016 0"/>
                </svg>
            </div>
            <h3 id="confirmTitle">Buat pesanan ini?</h3>
            <p>Pastikan produk dan metode pembayaran sudah benar.</p>

            <div class="co-modal-info">
                <div><span>Metode</span><strong id="confirmMethod">QRIS</strong></div>
                <div><span>Total</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
            </div>

            <div class="co-modal-actions">
                <button type="button" class="co-modal-cancel" id="confirmCancel">Periksa lagi</button>
                <button type="button" class="co-modal-ok" id="confirmOk">Ya, buat pesanan</button>
            </div>
        </div>
    </div>
</div>
@endsection