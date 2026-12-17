<?php

namespace App\Models;

use App\Enums\StatusCalon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CalonPenghuni extends Model
{
    use HasFactory;

    protected $table = 'calon_penghuni';

    protected $fillable = ['kode_daftar', 'nama', 'no_hp', 'email', 'pekerjaan', 'tipe_kamar_id', 'rencana_masuk', 'status', 'persetujuan_data_pada'];

    protected function casts(): array
    {
        return ['rencana_masuk' => 'date', 'status' => StatusCalon::class, 'persetujuan_data_pada' => 'datetime'];
    }

    public function tipeKamar(): BelongsTo
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function jadwalSurvei(): HasMany
    {
        return $this->hasMany(JadwalSurvei::class)->latest();
    }

    public function surveiTerakhir(): HasOne
    {
        return $this->hasOne(JadwalSurvei::class)->latestOfMany();
    }

    public function pembayaranDp(): HasMany
    {
        return $this->hasMany(PembayaranDp::class)->latest();
    }

    public function dpTerakhir(): HasOne
    {
        return $this->hasOne(PembayaranDp::class)->latestOfMany();
    }

    public function daftarTunggu(): HasOne
    {
        return $this->hasOne(DaftarTunggu::class);
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class);
    }

    public function namaTipeDiminati(): string
    {
        return $this->tipeKamar?->nama_tipe ?? 'Bebas';
    }
}
