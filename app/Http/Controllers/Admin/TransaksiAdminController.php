<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiAdminController extends Controller
{
    // LIST TRANSAKSI
    public function index()
    {
        $transaksi = Transaksi::with('booking.user')
            ->latest()
            ->get();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    // DETAIL TRANSAKSI
    public function show($id)
    {
        $transaksi = Transaksi::with('booking.user')
            ->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    // APPROVE TRANSAKSI
    public function approve($id)
{
    $transaksi = Transaksi::findOrFail($id);

    // update transaksi
    $transaksi->status = 'disetujui';
    $transaksi->save();

    // 🔥 update booking juga
    $transaksi->booking->status = 'disetujui';
    $transaksi->booking->save();

    return redirect()->back()->with('success', 'Transaksi disetujui');
}

public function reject($id)
{
    $transaksi = Transaksi::findOrFail($id);

    $transaksi->status = 'ditolak';
    $transaksi->save();

    // 🔥 update booking juga
    $transaksi->booking->status = 'ditolak';
    $transaksi->booking->save();

    return redirect()->back()->with('error', 'Transaksi ditolak');
}



}
