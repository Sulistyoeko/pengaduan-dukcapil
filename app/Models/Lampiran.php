<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Lampiran extends Model
{
    protected $table = 'lampiran';

    protected $fillable = ['pengaduan_id', 'nama_file', 'path', 'mime_type', 'ukuran'];

    public function pengaduan(): BelongsTo { return $this->belongsTo(Pengaduan::class); }

    public function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }
}
