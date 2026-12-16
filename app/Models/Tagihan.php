<?php

namespace App\Models;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTagihan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';

    protected $fillable = ['sewa_id', 'periode', 'jumlah', 'jatuh_tempo', 'status'];

    protected function casts(): array
    {
        return ['jumlah' => 'decimal:2', 'jatuh_tempo' => 'date', 'status' => StatusTagihan::class];
    }

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class)->latest();
    }

    public function pembayaranTerakhir(): HasOne
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany();
    }

    public function pembayaranDisetujui(): HasOne
    {
        return $this->hasOne(Pembayaran::class)->where('status_verifikasi', StatusPembayaran::Disetujui)->latestOfMany();
    }

    public function bulan(): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', $this->periode.'-01');
    }

    /** "Desember 2026" */
    public function namaPeriode(): string
    {
        return $this->bulan()->translatedFormat('F Y');
    }

    public function sudahLunas(): bool
    {
        return $this->status === StatusTagihan::Lunas;
    }

    public function bisaDibayar(): bool
    {
        return in_array($this->status, [StatusTagihan::BelumBayar, StatusTagihan::Terlambat], true);
    }
}
