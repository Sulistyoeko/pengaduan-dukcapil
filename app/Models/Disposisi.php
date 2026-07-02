<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disposisi extends Model
{
    protected $table = 'disposisi';

    protected $fillable = ['pengaduan_id', 'dari_user_id', 'ke_user_id', 'catatan', 'tanggal_disposisi'];

    protected function casts(): array
    {
        return ['tanggal_disposisi' => 'datetime'];
    }

    public function pengaduan(): BelongsTo { return $this->belongsTo(Pengaduan::class); }
    public function dari(): BelongsTo      { return $this->belongsTo(User::class, 'dari_user_id'); }
    public function ke(): BelongsTo        { return $this->belongsTo(User::class, 'ke_user_id'); }
}
