<?php

namespace App\Models;

use App\Enums\StatusKamar;
use App\Enums\StatusSewa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $fillable = ['kode_kamar', 'tipe_kamar_id', 'lantai', 'status', 'catatan'];

    protected function casts(): array
    {
        return ['status' => StatusKamar::class, 'lantai' => 'integer'];
    }

    public function tipeKamar(): BelongsTo
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class);
    }

    public function sewaAktif(): HasOne
    {
        return $this->hasOne(Sewa::class)->where('status', StatusSewa::Aktif)->latestOfMany();
    }

    public function laporanKerusakan(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class);
    }
}
