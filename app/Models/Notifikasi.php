<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'pengaduan_id', 'judul', 'pesan', 'dibaca'];

    protected function casts(): array
    {
        return ['dibaca' => 'boolean'];
    }

    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
    public function pengaduan(): BelongsTo { return $this->belongsTo(Pengaduan::class); }

    public function scopeBelumDibaca($q) { return $q->where('dibaca', false); }
}
