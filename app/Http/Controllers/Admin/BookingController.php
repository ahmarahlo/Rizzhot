<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar semua booking dari semua user.
     */
    public function index()
    {
        $bookings = Booking::with('user', 'room')->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Mengubah status booking menjadi 'confirmed'.
     */
    public function confirm(Booking $booking)
    {
        $booking->status = 'confirmed';
        $booking->save();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dikonfirmasi.');
    }

    /**
     * Mengubah status booking menjadi 'cancelled'.
     */
    public function cancel(Booking $booking)
    {
        $booking->status = 'cancelled';
        $booking->save();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }
}
