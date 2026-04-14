<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // halaman upload bukti
    public function create($id)
    {
        $booking = Booking::with('schedule')->findOrFail($id);

        return view('user.payment', compact('booking'));
    }

    // proses upload bukti
    public function store(Request $request, $booking_id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = null;

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payments', 'public');
        }

        Payment::create([
            'booking_id' => $booking_id,
            'payment_method' => $request->payment_method,
            'payment_proof' => $path,
            'status' => 'waiting_confirmation'
        ]);

        return redirect('/dashboard')->with('success', 'Payment berhasil dikirim');

    }
}
