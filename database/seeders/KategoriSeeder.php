<?php

namespace Database\Seeders;

use App\Models\KategoriPengaduan;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'KTP Elektronik (KTP-el)',
            'Kartu Keluarga (KK)',
            'Akta Kelahiran',
            'Akta Kematian',
            'Akta Perkawinan',
            'Akta Perceraian',
            'Kartu Identitas Anak (KIA)',
            'Surat Keterangan Pindah Datang',
            'Layanan Lainnya',
        ];

        foreach ($items as $nama) {
            KategoriPengaduan::create(['nama' => $nama, 'is_active' => true]);
        }
    }
}
