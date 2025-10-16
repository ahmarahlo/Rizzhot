<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::latest()->get();
        // Nanti kita akan buat view ini
        return view('admin.facilities.index', compact('facilities'));
    }

    public function create()
    {
        // Nanti kita akan buat view ini
        return view('admin.facilities.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:facilities']);
        Facility::create($request->all());
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Facility $facility)
    {
        // Nanti kita akan buat view ini
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $request->validate(['name' => 'required|string|max:255|unique:facilities,name,' . $facility->id]);
        $facility->update($request->all());
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}