<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama untuk admin.
     */
    public function index()
    {
        // Nantinya Anda bisa menambahkan data seperti jumlah booking, user baru, dll.
        return view('admin.dashboard');
    }
}