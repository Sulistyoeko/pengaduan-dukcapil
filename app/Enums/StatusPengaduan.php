<?php

namespace App\Enums;

enum StatusPengaduan: string
{
    case MENUNGGU     = 'menunggu';
    case DIVERIFIKASI = 'diverifikasi';
    case DIPROSES     = 'diproses';
    case SELESAI      = 'selesai';
    case DITOLAK      = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::MENUNGGU     => 'Menunggu Verifikasi',
            self::DIVERIFIKASI => 'Diverifikasi',
            self::DIPROSES     => 'Sedang Diproses',
            self::SELESAI      => 'Selesai',
            self::DITOLAK      => 'Ditolak',
        };
    }

    /** Kelas warna badge (mis. untuk Tailwind/Bootstrap). */
    public function color(): string
    {
        return match ($this) {
            self::MENUNGGU     => 'gray',
            self::DIVERIFIKASI => 'blue',
            self::DIPROSES     => 'yellow',
            self::SELESAI      => 'green',
            self::DITOLAK      => 'red',
        };
    }
}
