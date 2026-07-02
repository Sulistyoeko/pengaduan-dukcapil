<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistik = [
            'total'    => Pengaduan::count(),
            'menunggu' => Pengaduan::status(StatusPengaduan::MENUNGGU)->count(),
            'diproses' => Pengaduan::status(StatusPengaduan::DIPROSES)->count(),
            'selesai'  => Pengaduan::status(StatusPengaduan::SELESAI)->count(),
            'ditolak'  => Pengaduan::status(StatusPengaduan::DITOLAK)->count(),
        ];

        $terbaru = Pengaduan::with('kategori')->latest()->take(10)->get();

        return view('dashboard', compact('statistik', 'terbaru'));
    }
}
