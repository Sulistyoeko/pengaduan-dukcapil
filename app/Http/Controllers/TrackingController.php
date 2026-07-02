<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengaduan;
use App\Models\Feedback;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function form(): View
    {
        return view('tracking.form');
    }

    public function cek(Request $request): RedirectResponse
    {
        $request->validate(['kode_tiket' => ['required', 'string']]);

        return redirect()->route('tracking.show', $request->kode_tiket);
    }

    public function show(string $kode_tiket): View
    {
        $pengaduan = Pengaduan::with([
                'kategori', 'petugas',
                'riwayatStatus.user',
                'tanggapan' => fn ($q) => $q->publik()->with('user')->latest(),
                'lampiran', 'feedback',
            ])
            ->where('kode_tiket', $kode_tiket)
            ->firstOrFail();

        return view('tracking.show', compact('pengaduan'));
    }

    public function feedback(Request $request, string $kode_tiket): RedirectResponse
    {
        $pengaduan = Pengaduan::where('kode_tiket', $kode_tiket)->firstOrFail();

        abort_unless(
            $pengaduan->status === StatusPengaduan::SELESAI,
            403,
            'Penilaian hanya dapat diberikan untuk pengaduan yang sudah selesai.'
        );

        $data = $request->validate([
            'rating'   => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ]);

        Feedback::updateOrCreate(['pengaduan_id' => $pengaduan->id], $data);

        return back()->with('success', 'Terima kasih atas penilaian Anda.');
    }
}
