<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // DETAIL SCHEDULE
    public function show($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('user.booking_detail', compact('schedule'));
    }

    // PROSES ORDER (TANPA PAYMENT PROOF)
    public function store(Request $request, $id)
    {
        $request->validate([
            'total_seats' => 'required|integer|min:1',
            'payment_method' => 'required'
        ]);

        $schedule = Schedule::findOrFail($id);

        $total_price = $request->total_seats * $schedule->price;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'total_seats' => $request->total_seats,
            'total_price' => $total_price,
            'payment_method' => $request->payment_method,
            'status' => 'pending_payment'
        ]);

        // kurangi stok
        $schedule->decrement('stock', $request->total_seats);

        // redirect ke halaman payment
        return redirect("/payment/{$booking->id}");
    }

    // HISTORY
    public function history()
    {
        $orders = Booking::with(['schedule', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();


        return view('user.history', compact('orders'));
    }
    
}
