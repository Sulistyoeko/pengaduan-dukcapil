<?php

namespace Database\Seeders;

use App\Enums\Prioritas;
use App\Enums\StatusPengaduan;
use App\Models\KategoriPengaduan;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $warga = User::where('role', 'masyarakat')->first();
        $kategori = KategoriPengaduan::all();

        $samples = [
            ['judul' => 'KTP-el belum jadi setelah 2 bulan',          'status' => StatusPengaduan::DIPROSES,  'prioritas' => Prioritas::TINGGI],
            ['judul' => 'Kesalahan penulisan nama di Kartu Keluarga',  'status' => StatusPengaduan::SELESAI,   'prioritas' => Prioritas::SEDANG],
            ['judul' => 'Antrian loket Akta Kelahiran terlalu lama',   'status' => StatusPengaduan::MENUNGGU,  'prioritas' => Prioritas::RENDAH],
        ];

        foreach ($samples as $s) {
            $p = Pengaduan::create([
                'user_id'       => $warga?->id,
                'kategori_id'   => $kategori->random()->id,
                'judul'         => $s['judul'],
                'deskripsi'     => 'Contoh deskripsi pengaduan untuk: '.$s['judul'].'.',
                'nama_pelapor'  => $warga?->name ?? 'Warga',
                'no_hp_pelapor' => '0812'.random_int(10000000, 99999999),
                'prioritas'     => $s['prioritas'],
            ]);

            $p->riwayatStatus()->create([
                'status'     => StatusPengaduan::MENUNGGU,
                'keterangan' => 'Pengaduan diterima sistem.',
            ]);

            if ($s['status'] !== StatusPengaduan::MENUNGGU) {
                $p->ubahStatus($s['status'], 'Status awal (data contoh seeder).');
            }
        }
    }
}
