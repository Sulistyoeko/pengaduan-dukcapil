<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Pengaduan::with('user')
            ->latest()
            ->get();

        $totalPengaduan = Pengaduan::count();

        $menunggu = Pengaduan::where('status', 'Menunggu')->count();

        $diproses = Pengaduan::where('status', 'Diproses')->count();

        $selesai = Pengaduan::where('status', 'Selesai')->count();

        return view('admin.pengaduan.index', compact(
            'pengaduans',
            'totalPengaduan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    public function show(Pengaduan $pengaduan)
    {
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
            'tanggapan' => 'nullable|string',
        ]);

        $pengaduan->update([
            'status' => $request->status,
            'tanggapan' => $request->tanggapan,
        ]);

        return redirect()
            ->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }
}
