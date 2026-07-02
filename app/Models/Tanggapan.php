<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tanggapan extends Model
{
    protected $table = 'tanggapan';

    protected $fillable = ['pengaduan_id', 'user_id', 'isi', 'is_internal'];

    protected function casts(): array
    {
        return ['is_internal' => 'boolean'];
    }

    public function pengaduan(): BelongsTo { return $this->belongsTo(Pengaduan::class); }
    public function user(): BelongsTo      { return $this->belongsTo(User::class); }

    public function scopePublik($q) { return $q->where('is_internal', false); }
}
