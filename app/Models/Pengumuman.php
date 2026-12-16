<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pengumuman dari penjaga/manager ke penghuni (semua atau satu lantai).
 */
class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';

    protected $fillable = ['user_id', 'judul', 'pesan', 'lantai', 'jumlah_penerima'];

    protected function casts(): array
    {
        return ['lantai' => 'integer', 'jumlah_penerima' => 'integer'];
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function targetLabel(): string
    {
        return $this->lantai === null ? 'Semua penghuni' : 'Penghuni lantai '.$this->lantai;
    }
}
