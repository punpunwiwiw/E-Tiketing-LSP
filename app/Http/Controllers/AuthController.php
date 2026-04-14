<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =========================
    // LOGIN PAGE
    // =========================
    public function login()
    {
        return view('auth.login');
    }

    // =========================
    // REGISTER PAGE
    // =========================
    public function register()
    {
        return view('auth.register');
    }

    // =========================
    // REGISTER PROCESS
    // =========================
    public function postRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return redirect('/')->with('success', 'Register berhasil, silakan login');
    }

    // =========================
    // LOGIN PROCESS (FIX UTAMA)
    // =========================
    public function postLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            // 🔥 WAJIB BIAR SESSION TIDAK HILANG
            $request->session()->regenerate();

            // redirect ke dashboard
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    // =========================
    // DASHBOARD (ADMIN & USER)
    // =========================
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/');
        }

        // ADMIN
        if ($user->role == 'admin') {

            $schedules = Schedule::latest()->get();

            $bookings = Booking::with(['user', 'schedule'])
                ->latest()
                ->get();

            return view('admin.dashboard', compact('schedules', 'bookings'));
        }

        $bookings = Booking::with(['user', 'schedule', 'payment'])
            ->latest()
            ->get();



        // USER
        $schedules = Schedule::where('stock', '>', 0)->get();

        return view('user.dashboard', compact('schedules'));
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}
