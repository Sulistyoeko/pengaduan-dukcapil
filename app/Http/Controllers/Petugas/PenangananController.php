<?php

namespace App\Http\Controllers\Petugas;

use App\Enums\StatusPengaduan;
use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenangananController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengaduan::with(['kategori', 'petugas'])->latest();

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        // Petugas hanya melihat pengaduan yang didisposisikan kepadanya
        if (Auth::user()->isPetugas()) {
            $query->where('petugas_id', Auth::id());
        }

        return view('petugas.index', [
            'pengaduan' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load([
            'kategori', 'pelapor', 'petugas',
            'riwayatStatus.user', 'tanggapan.user', 'lampiran', 'disposisi.ke',
        ]);

        return view('petugas.show', compact('pengaduan'));
    }

    public function verifikasi(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'keputusan'  => ['required', 'in:terima,tolak'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['keputusan'] === 'tolak') {
            $pengaduan->ubahStatus(StatusPengaduan::DITOLAK, $data['keterangan'] ?? 'Pengaduan ditolak.', Auth::id());
            $this->kirimNotifikasi($pengaduan, 'Pengaduan Ditolak', "Pengaduan {$pengaduan->kode_tiket} ditolak.");
        } else {
            $pengaduan->ubahStatus(StatusPengaduan::DIVERIFIKASI, $data['keterangan'] ?? 'Pengaduan diverifikasi.', Auth::id());
            $this->kirimNotifikasi($pengaduan, 'Pengaduan Diverifikasi', "Pengaduan {$pengaduan->kode_tiket} telah diverifikasi.");
        }

        return back()->with('success', 'Hasil verifikasi tersimpan.');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'status'     => ['required', Rule::enum(StatusPengaduan::class)],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $pengaduan->ubahStatus(StatusPengaduan::from($data['status']), $data['keterangan'] ?? null, Auth::id());

        return back()->with('success', 'Status pengaduan diperbarui.');
    }

    public function tanggapan(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'isi'         => ['required', 'string', 'max:1000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $pengaduan->tanggapan()->create([
            'user_id'     => Auth::id(),
            'isi'         => $data['isi'],
            'is_internal' => $request->boolean('is_internal'),
        ]);

        return back()->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    public function selesai(Pengaduan $pengaduan): RedirectResponse
    {
        $pengaduan->ubahStatus(StatusPengaduan::SELESAI, 'Pengaduan telah diselesaikan.', Auth::id());
        $this->kirimNotifikasi($pengaduan, 'Pengaduan Selesai', "Pengaduan {$pengaduan->kode_tiket} telah selesai ditangani.");

        return back()->with('success', 'Pengaduan ditandai selesai.');
    }

    private function kirimNotifikasi(Pengaduan $pengaduan, string $judul, string $pesan): void
    {
        if ($pengaduan->user_id) {
            $pengaduan->pelapor->notifikasi()->create([
                'pengaduan_id' => $pengaduan->id,
                'judul'        => $judul,
                'pesan'        => $pesan,
            ]);
        }
        // TODO: integrasikan email / WhatsApp gateway di sini bila diperlukan.
    }
}
