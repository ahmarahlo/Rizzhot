<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController; // <-- Ditambahkan untuk kepraktisan
use App\Http\Controllers\BookingController;

// Import Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ## RUTE PUBLIK / TAMU ##

// Halaman utama sekarang langsung memanggil RoomController untuk menampilkan daftar kamar
Route::get('/', [RoomController::class, 'index'])->name('home');

// Rute '/rooms' yang lama dihapus karena sudah digantikan oleh halaman utama
// Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index'); 

// Rute untuk melihat detail kamar tetap ada
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');


// ## RUTE USER TERAUTENTIKASI ##
Route::middleware('auth')->group(function () {
    // Rute dashboard bawaan Breeze
    Route::get('/dashboard', function () {
        // Cek jika user adalah admin, arahkan ke dashboard admin
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        // Jika user biasa, tampilkan dashboard user
        return view('dashboard');
    })->name('dashboard');

    // Rute Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Booking User
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.my');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
});

// ## RUTE KHUSUS ADMIN ##
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Rute CRUD (Resourceful)
    Route::resource('rooms', AdminRoomController::class);
    Route::resource('room-types', RoomTypeController::class);
    Route::resource('facilities', FacilityController::class);

    // Rute Manajemen Booking
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');

    // ... Rute admin lainnya ...

    // Rute Manajemen Booking
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    // TAMBAHKAN DUA BARIS DI BAWAH INI
    Route::patch('bookings/{booking}/confirm', [AdminBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::patch('bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

    // ...
});

require __DIR__ . '/auth.php';
