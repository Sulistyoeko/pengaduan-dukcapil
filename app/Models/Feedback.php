<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = ['pengaduan_id', 'rating', 'komentar'];

    public function pengaduan(): BelongsTo { return $this->belongsTo(Pengaduan::class); }
}
