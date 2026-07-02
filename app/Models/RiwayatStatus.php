<?php

namespace App\Models;

use App\Enums\StatusPengaduan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    protected $fillable = ['pengaduan_id', 'user_id', 'status', 'keterangan'];

    protected function casts(): array
    {
        return ['status' => StatusPengaduan::class];
    }

    public function pengaduan(): BelongsTo { return $this->belongsTo(Pengaduan::class); }
    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
}
