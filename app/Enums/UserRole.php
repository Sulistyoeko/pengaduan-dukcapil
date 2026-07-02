<?php

namespace App\Enums;

enum UserRole: string
{
    case MASYARAKAT   = 'masyarakat';
    case PETUGAS      = 'petugas';
    case ADMIN        = 'admin';
    case KEPALA_DINAS = 'kepala_dinas';

    public function label(): string
    {
        return match ($this) {
            self::MASYARAKAT   => 'Masyarakat',
            self::PETUGAS      => 'Petugas',
            self::ADMIN        => 'Administrator',
            self::KEPALA_DINAS => 'Kepala Dinas',
        };
    }

    public static function options(): array
    {
        return array_map(fn ($c) => ['value' => $c->value, 'label' => $c->label()], self::cases());
    }
}
