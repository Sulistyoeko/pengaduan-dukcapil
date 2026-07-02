<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'nik', 'no_hp', 'alamat', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,
            'is_active'         => 'boolean',
        ];
    }

    public function isAdmin(): bool       { return $this->role === UserRole::ADMIN; }
    public function isPetugas(): bool     { return $this->role === UserRole::PETUGAS; }
    public function isKepalaDinas(): bool { return $this->role === UserRole::KEPALA_DINAS; }

    // ---------- Relasi ----------
    public function pengaduan(): HasMany          { return $this->hasMany(Pengaduan::class, 'user_id'); }
    public function pengaduanDitangani(): HasMany { return $this->hasMany(Pengaduan::class, 'petugas_id'); }
    public function tanggapan(): HasMany          { return $this->hasMany(Tanggapan::class, 'user_id'); }
    public function notifikasi(): HasMany         { return $this->hasMany(Notifikasi::class, 'user_id'); }

    public function scopePetugas($q) { return $q->where('role', UserRole::PETUGAS->value); }
}
