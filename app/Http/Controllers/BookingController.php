<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Menampilkan riwayat booking milik user yang sedang login.
     */
    public function index()
    {
        $myBookings = Booking::where('user_id', auth()->id())
            ->with('room')
            ->latest()
            ->get();
            
        return view('pages.bookings.my-bookings', compact('myBookings'));
    }

    /**
     * Menyimpan data booking baru setelah divalidasi dan dicek konfliknya.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        // Aturan 'after:check_in_date' akan otomatis memberikan error
        // jika tanggal check-out sebelum atau sama dengan tanggal check-in.
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        
        // 2. LOGIKA KUNCI: PENGECEKAN KONFLIK JADWAL
        $isAlreadyBooked = Booking::where('room_id', $request->room_id)
            // Hanya periksa booking yang statusnya BUKAN 'cancelled'
            ->where('status', '!=', 'cancelled')
            // Cek apakah ada jadwal yang tumpang tindih
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in_date', '<', $checkOut)
                      ->where('check_out_date', '>', $checkIn);
            })
            ->exists(); // Cukup cek apakah ada (exists) untuk efisiensi

        // Jika ditemukan ada booking yang bentrok, hentikan proses
        if ($isAlreadyBooked) {
            return back()
                ->withErrors(['check_in_date' => 'Maaf, kamar ini sudah dipesan pada rentang tanggal yang Anda pilih.'])
                ->withInput(); // withInput() agar tanggal yang sudah dipilih tidak hilang
        }

        // 3. Jika Lolos, Lanjutkan Proses Booking
        $room = Room::findOrFail($request->room_id);

        $numberOfNights = $checkOut->diffInDays($checkIn);
        $totalPrice = $numberOfNights * $room->price_per_night;

        Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.my')->with('success', 'Kamar berhasil di-booking! Menunggu konfirmasi dari admin.');
    }
}