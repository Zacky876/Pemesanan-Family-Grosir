@extends('user.layout.app')

@section('title', 'Pesanan Berhasil')
@section('page_title', 'Pesanan Berhasil')
@section('page_subtitle', 'Pesanan kamu sudah kami terima.')

@section('content')
@vite(['resources/css/user/checkout.css', 'resources/js/user/checkout.js'])

@php
    $hasProof = !empty($order->payment_proof);
    $needsQris = $order->payment_method === 'qris'
        && !in_array($order->payment_status, ['paid', 'failed']);
@endphp

<div class="sc-page">

    {{-- ===== Banner ===== --}}
    <section class="sc-hero">
        <div class="sc-check" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12.5l4.5 4.5L19 7.5"/>
            </svg>
        </div>
        <div>
            <h2>Pesanan berhasil dibuat</h2>
            <p>Silakan tunggu pesanan diproses oleh kasir.</p>
        </div>
        <div class="sc-code">
            Kode pesanan
            <strong>{{ $order->transaction_code }}</strong>
        </div>
    </section>

    <div class="sc-layout">

        {{-- ===== KIRI: Detail pesanan ===== --}}
        <section class="sc-card">
            <h3>Detail pesanan</h3>
            <p class="sc-sub">
                Status pesanan: <strong>{{ ucfirst($order->status) }}</strong>
            </p>

            <div class="sc-table-wrap">
                <table class="sc-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="is-num">Jumlah</th>
                            <th class="is-num">Harga</th>
                            <th class="is-num">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td class="is-num">{{ $item->quantity }}</td>
                                <td class="is-num">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="is-num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="is-num">Total</td>
                            <td class="is-num">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        {{-- ===== KANAN: Konfirmasi pembayaran ===== --}}
        <aside class="sc-card">
            <h3>Konfirmasi pembayaran</h3>
            <p class="sc-sub">Cek metode dan status pembayaran pesanan ini.</p>

            <div class="sc-row">
                <span>Metode</span>
                <strong>
                    @if ($order->payment_method === 'qris')
                        QRIS
                    @elseif ($order->payment_method === 'cash')
                        Tunai
                    @else
                        Belum ditentukan
                    @endif
                </strong>
            </div>

            <div class="sc-row">
                <span>Status</span>
                @if ($order->payment_status === 'paid')
                    <span class="sc-badge sc-badge--ok">Dibayar</span>
                @elseif ($order->payment_status === 'failed')
                    <span class="sc-badge sc-badge--fail">Gagal</span>
                @elseif ($order->payment_method === 'qris' && $hasProof)
                    <span class="sc-badge sc-badge--wait">Menunggu verifikasi</span>
                @else
                    <span class="sc-badge sc-badge--wait">Belum dibayar</span>
                @endif
            </div>

            {{-- ---------- QRIS ---------- --}}
            @if ($order->payment_method === 'qris')

                @if ($order->payment_status === 'paid')
                    <div class="sc-box sc-box--ok">
                        <p>Pembayaran sudah dikonfirmasi oleh admin atau kasir.</p>
                    </div>

                @elseif ($order->payment_status === 'failed')
                    <div class="sc-box sc-box--fail">
                        <p>Pembayaran gagal. Silakan hubungi admin untuk mendapatkan bantuan.</p>
                    </div>

                @elseif ($hasProof)
                    <div class="sc-box sc-box--wait">
                        <p>Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi admin atau kasir.</p>
                    </div>

                @else
                    <div class="sc-box sc-box--wait">
                        <p>Bayar lewat QRIS sebesar
                            <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>,
                            lalu unggah bukti pembayaran di bawah.</p>
                    </div>

                    <button type="button" class="sc-btn-ghost" id="scQrisShow" style="margin-top:0">
                        Tampilkan QRIS
                    </button>

                    <h4 class="sc-upload-title">Kirim bukti pembayaran</h4>

                    <form action="{{ route('user.payment.proof', $order->id) }}"
                          method="POST" enctype="multipart/form-data" id="proofForm">
                        @csrf

                        <label class="sc-dropzone" for="payment_proof">
                            <strong id="proofFileName">Pilih file bukti pembayaran</strong>
                            JPG, PNG, atau WebP, maksimal 2 MB
                            <input type="file" id="payment_proof" name="payment_proof"
                                   accept=".jpg,.jpeg,.png,.webp" required>
                        </label>

                        <img id="proofPreview" class="sc-preview" alt="Pratinjau bukti pembayaran">
                        <p class="sc-error" id="proofError"></p>

                        <button type="submit" class="sc-btn" id="proofSubmit">
                            Kirim bukti pembayaran
                        </button>
                    </form>
                @endif

            {{-- ---------- Tunai ---------- --}}
            @elseif ($order->payment_method === 'cash')
                @if ($order->payment_status === 'paid')
                    <div class="sc-box sc-box--ok">
                        <p>Pembayaran tunai sudah diterima oleh kasir.</p>
                    </div>
                @else
                    <div class="sc-box sc-box--wait">
                        <p>Bayar langsung kepada kasir.</p>
                        <p>Pesanan menunggu konfirmasi pembayaran.</p>
                    </div>
                @endif
            @endif

            <a href="{{ route('user.products.index') }}" class="sc-btn-ghost">Kembali belanja</a>
        </aside>

    </div>

    {{-- ===== Modal QRIS ===== --}}
    @if ($needsQris && !$hasProof)
        <div class="sc-modal" id="scQrisModal" role="dialog" aria-modal="true" aria-labelledby="scQrisTitle">
            <div class="sc-modal-box">
                <h3 id="scQrisTitle">Scan QRIS</h3>
                <p class="sc-hint">GoPay, OVO, DANA, ShopeePay, atau mobile banking</p>

                <img src="{{ asset('images/qris.png') }}" alt="QRIS Youngmart">

                <p class="sc-modal-amount">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                <p class="sc-hint">Masukkan nominal sesuai total pesanan.</p>

                <a href="{{ asset('images/qris.png') }}" download="qris-youngmart.png" class="sc-btn">
                    Simpan QRIS
                </a>
                <button type="button" class="sc-btn-ghost" id="scQrisClose" style="width:100%">Tutup</button>
            </div>
        </div>
    @endif

</div>
@endsection