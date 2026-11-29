<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Menyimpan bukti pembayaran QRIS
    public function uploadProof(Request $request, int $transaction)
    {
        $request->validate([
            'payment_proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $order = DB::table('transactions')
            ->where('id', $transaction)
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($order, 404);

        if ($order->payment_method !== 'qris') {
            return back()->withErrors([
                'payment_proof' => 'Pesanan ini tidak menggunakan QRIS.',
            ]);
        }

        if ($order->payment_status === 'paid') {
            return back()->withErrors([
                'payment_proof' => 'Pembayaran pesanan ini sudah dikonfirmasi.',
            ]);
        }

        if ($order->payment_status === 'failed') {
            return back()->withErrors([
                'payment_proof' => 'Pembayaran gagal. Silakan hubungi admin.',
            ]);
        }

        // Halaman success sudah menyembunyikan form setelah bukti terkirim,
        // jadi tolak juga di server agar file lama tidak tertimpa.
        if (!empty($order->payment_proof)) {
            return back()->withErrors([
                'payment_proof' => 'Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi.',
            ]);
        }

        $path = $request->file('payment_proof')
            ->store('payment-proofs', 'local');

        DB::table('transactions')
            ->where('id', $order->id)
            ->update([
                'payment_proof' => $path,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('user.checkout.success', $order->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin atau kasir.');
    }
}