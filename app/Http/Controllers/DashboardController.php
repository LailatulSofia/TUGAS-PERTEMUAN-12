<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_buku' => Buku::count(),
            'buku_tersedia' => Buku::where('stok', '>', 0)->count(),
            'buku_habis' => Buku::where('stok', 0)->count(),
            'total_anggota' => Anggota::count(),
            'anggota_aktif' => Anggota::where('status', 'Aktif')->count(),
            'anggota_nonaktif' => Anggota::where('status', 'Nonaktif')->count(),
        ];

        $buku_terbaru = Buku::latest()->take(5)->get();
        $anggota_terbaru = Anggota::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'buku_terbaru', 'anggota_terbaru'));
    }
}