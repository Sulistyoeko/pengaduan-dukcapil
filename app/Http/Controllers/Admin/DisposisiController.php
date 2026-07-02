<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPengaduan;
use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisposisiController extends Controller
{
    public function store(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'ke_user_id' => ['required', 'exists:users,id'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        $pengaduan->disposisi()->create([
            'dari_user_id'      => Auth::id(),
            'ke_user_id'        => $data['ke_user_id'],
            'catatan'           => $data['catatan'] ?? null,
            'tanggal_disposisi' => now(),
        ]);

        $pengaduan->update(['petugas_id' => $data['ke_user_id']]);
        $pengaduan->ubahStatus(StatusPengaduan::DIPROSES, 'Pengaduan didisposisikan ke petugas penanggung jawab.', Auth::id());

        return back()->with('success', 'Pengaduan berhasil didisposisikan.');
    }
}
