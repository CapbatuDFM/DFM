<?php

namespace App\Models;

use App\Enums\StatusKebersihan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanKebersihan extends Model
{
    use HasFactory;

    protected $table = 'permintaan_kebersihan';

    protected $fillable = ['penghuni_id', 'tanggal', 'slot', 'catatan', 'status', 'petugas_id', 'selesai_pada'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'status' => StatusKebersihan::class, 'selesai_pada' => 'datetime'];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function transaksiBarang(): HasMany
    {
        return $this->hasMany(TransaksiBarang::class);
    }
}
