<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'judul', 'pesan', 'jenis', 'tautan', 'sudah_dibaca'];

    protected function casts(): array
    {
        return ['sudah_dibaca' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBelumDibaca(Builder $query): Builder
    {
        return $query->where('sudah_dibaca', false);
    }
}
