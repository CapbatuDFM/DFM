<?php

namespace App\Models;

use App\Enums\StatusLaporan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kerusakan';

    protected $fillable = ['penghuni_id', 'kamar_id', 'kategori', 'deskripsi', 'foto', 'status', 'catatan_penanganan', 'ditangani_oleh', 'tanggal_lapor', 'tanggal_selesai'];

    protected function casts(): array
    {
        return ['status' => StatusLaporan::class, 'tanggal_lapor' => 'datetime', 'tanggal_selesai' => 'datetime'];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function penangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}
