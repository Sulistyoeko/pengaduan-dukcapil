<?php

namespace App\Models;

use App\Enums\Prioritas;
use App\Enums\StatusPengaduan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    protected $fillable = [
        'kode_tiket', 'user_id', 'kategori_id', 'petugas_id',
        'judul', 'deskripsi',
        'nama_pelapor', 'nik_pelapor', 'no_hp_pelapor', 'email_pelapor',
        'status', 'prioritas', 'tanggal_pengaduan', 'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'status'            => StatusPengaduan::class,
            'prioritas'         => Prioritas::class,
            'tanggal_pengaduan' => 'datetime',
            'tanggal_selesai'   => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Pengaduan $p) {
            $p->kode_tiket        ??= self::generateKodeTiket();
            $p->status            ??= StatusPengaduan::MENUNGGU;
            $p->prioritas         ??= Prioritas::SEDANG;
            $p->tanggal_pengaduan ??= now();
        });
    }

    /** Format kode tiket: PGD-YYYYMMDD-0001 */
    public static function generateKodeTiket(): string
    {
        $urut = self::whereDate('created_at', today())->count() + 1;

        return 'PGD-'.now()->format('Ymd').'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    /** Ubah status + catat ke riwayat (mekanisme tracking). */
    public function ubahStatus(StatusPengaduan $status, ?string $keterangan = null, ?int $userId = null): void
    {
        $this->status = $status;

        if ($status === StatusPengaduan::SELESAI && blank($this->tanggal_selesai)) {
            $this->tanggal_selesai = now();
        }

        $this->save();

        $this->riwayatStatus()->create([
            'status'     => $status,
            'keterangan' => $keterangan,
            'user_id'    => $userId,
        ]);
    }

    // ---------- Relasi ----------
    public function pelapor(): BelongsTo       { return $this->belongsTo(User::class, 'user_id'); }
    public function petugas(): BelongsTo       { return $this->belongsTo(User::class, 'petugas_id'); }
    public function kategori(): BelongsTo      { return $this->belongsTo(KategoriPengaduan::class, 'kategori_id'); }
    public function riwayatStatus(): HasMany   { return $this->hasMany(RiwayatStatus::class)->latest(); }
    public function disposisi(): HasMany       { return $this->hasMany(Disposisi::class); }
    public function tanggapan(): HasMany       { return $this->hasMany(Tanggapan::class); }
    public function lampiran(): HasMany        { return $this->hasMany(Lampiran::class); }
    public function feedback(): HasOne         { return $this->hasOne(Feedback::class); }

    // ---------- Scopes ----------
    public function scopeStatus($q, StatusPengaduan|string $s)
    {
        return $q->where('status', $s instanceof StatusPengaduan ? $s->value : $s);
    }
}
