<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function create($id)
    {
        $booking = Booking::findOrFail($id);
        return view('user.transaksi', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required',
            'metode' => 'required',
            'bukti' => 'required|image'
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        $path = $request->file('bukti')->store('bukti', 'public');

        Transaksi::create([
            'booking_id' => $request->booking_id,
            'total_bayar' => $booking->total_price,
            'metode_pembayaran' => $request->metode,
            'no_rekening' => $request->no_rekening,
            'nama_rekening' => $request->nama_rekening,
            'no_hp' => $request->no_hp,
            'nama_akun' => $request->nama_akun,
            'bukti' => $path,
            'status' => 'menunggu'
        ]);

        return redirect()->route('riwayat')
            ->with('success', 'Pembayaran berhasil dikirim');
    }
}
