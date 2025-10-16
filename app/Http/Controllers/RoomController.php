<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Menampilkan daftar semua kamar ke publik.
     */
    public function index()
    {
        // Ambil semua kamar beserta relasi tipe kamarnya untuk efisiensi query
        $rooms = Room::with('roomType', 'facilities')->latest()->paginate(9);
        return view('pages.rooms.index', compact('rooms'));
    }

    /**
     * Menampilkan detail dari satu kamar.
     */
    public function show(Room $room)
    {
        // Load relasi yang dibutuhkan
        $room->load('roomType', 'facilities');
        return view('pages.rooms.show', compact('room'));
    }
}