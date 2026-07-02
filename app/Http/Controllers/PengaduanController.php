<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengaduanRequest;
use App\Models\KategoriPengaduan;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function landing(): View
    {
        return view('welcome', ['kategori' => KategoriPengaduan::aktif()->get()]);
    }

    public function create(): View
    {
        return view('pengaduan.create', ['kategori' => KategoriPengaduan::aktif()->get()]);
    }

    public function store(StorePengaduanRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('lampiran');
        $data['user_id'] = Auth::id(); // null bila tamu

        $pengaduan = Pengaduan::create($data);

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $pengaduan->lampiran()->create([
                    'nama_file' => $file->getClientOriginalName(),
                    'path'      => $file->store('lampiran', 'public'),
                    'mime_type' => $file->getClientMimeType(),
                    'ukuran'    => $file->getSize(),
                ]);
            }
        }

        // catat status awal ke riwayat (tracking)
        $pengaduan->riwayatStatus()->create([
            'status'     => $pengaduan->status,
            'keterangan' => 'Pengaduan diterima sistem dan menunggu verifikasi.',
            'user_id'    => Auth::id(),
        ]);

        return redirect()
            ->route('tracking.show', $pengaduan->kode_tiket)
            ->with('success', 'Pengaduan berhasil dikirim. Simpan kode tiket Anda: '.$pengaduan->kode_tiket);
    }
}
