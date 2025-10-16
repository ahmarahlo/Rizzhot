<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Pastikan ini ada

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')->latest()->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        $facilities = Facility::all();
        return view('admin.rooms.create', compact('roomTypes', 'facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'room_type_id' => 'required|exists:room_types,id',
            'price_per_night' => 'required|numeric',
            'description' => 'nullable|string',
            'facilities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Validasi gambar
        ]);

        if ($request->hasFile('image')) {
            // Simpan gambar ke folder 'storage/app/public/rooms'
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room = Room::create($validated);
        if ($request->has('facilities')) {
            $room->facilities()->sync($request->facilities);
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dibuat.');
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        $facilities = Facility::all();
        $roomFacilityIds = $room->facilities->pluck('id')->toArray();
        return view('admin.rooms.edit', compact('room', 'roomTypes', 'facilities', 'roomFacilityIds'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'room_type_id' => 'required|exists:room_types,id',
            'price_per_night' => 'required|numeric',
            'description' => 'nullable|string',
            'facilities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
            // Simpan gambar baru
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($validated);
        $room->facilities()->sync($request->facilities ?? []);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        // Hapus gambar terkait sebelum menghapus data kamar
        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}