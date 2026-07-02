<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $dari   = $request->date('dari')   ?? now()->startOfMonth();
        $sampai = $request->date('sampai') ?? now()->endOfMonth();

        $perKategori = Pengaduan::selectRaw('kategori_id, count(*) as total')
            ->whereBetween('tanggal_pengaduan', [$dari, $sampai])
            ->groupBy('kategori_id')->with('kategori')->get();

        $perStatus = Pengaduan::selectRaw('status, count(*) as total')
            ->whereBetween('tanggal_pengaduan', [$dari, $sampai])
            ->groupBy('status')->pluck('total', 'status');

        return view('laporan.index', compact('perKategori', 'perStatus', 'dari', 'sampai'));
    }

    public function export(Request $request): StreamedResponse
    {
        $pengaduan = Pengaduan::with('kategori')->latest()->get();
        $filename  = 'laporan-pengaduan-'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($pengaduan) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Tiket', 'Kategori', 'Judul', 'Status', 'Prioritas', 'Tanggal Pengaduan']);
            foreach ($pengaduan as $p) {
                fputcsv($out, [
                    $p->kode_tiket,
                    $p->kategori?->nama,
                    $p->judul,
                    $p->status->label(),
                    $p->prioritas->label(),
                    optional($p->tanggal_pengaduan)->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
