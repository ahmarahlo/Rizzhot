<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::latest()->get();
        // Nanti kita akan buat view ini
        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        // Nanti kita akan buat view ini
        return view('admin.room-types.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:room_types']);
        RoomType::create($request->all());
        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil dibuat.');
    }

    public function edit(RoomType $roomType)
    {
        // Nanti kita akan buat view ini
        return view('admin.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $request->validate(['name' => 'required|string|max:255|unique:room_types,name,' . $roomType->id]);
        $roomType->update($request->all());
        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        $roomType->delete();
        return redirect()->route('admin.room-types.index')->with('success', 'Tipe kamar berhasil dihapus.');
    }
}