<?php

namespace App\Models;

use App\Enums\StatusSewa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sewa extends Model
{
    use HasFactory;

    protected $table = 'sewa';

    protected $fillable = ['penghuni_id', 'kamar_id', 'tanggal_masuk', 'tanggal_berakhir', 'tanggal_keluar', 'harga_sewa', 'status'];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_berakhir' => 'date',
            'tanggal_keluar' => 'date',
            'harga_sewa' => 'decimal:2',
            'status' => StatusSewa::class,
        ];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class)->orderByDesc('periode');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', StatusSewa::Aktif);
    }

    /** Lama kontrak dalam bulan. */
    public function lamaBulan(): int
    {
        return max(1, (int) round($this->tanggal_masuk->diffInMonths($this->tanggal_berakhir->copy()->addDay())));
    }

    /** Bulan ke-berapa kontrak sedang berjalan. */
    public function bulanBerjalan(): int
    {
        return min($this->lamaBulan(), max(1, (int) $this->tanggal_masuk->diffInMonths(now()) + 1));
    }

    /** Persentase kontrak yang sudah berjalan (0–100). */
    public function persenBerjalan(): int
    {
        $total = max(1, $this->tanggal_masuk->diffInDays($this->tanggal_berakhir));

        return (int) min(100, max(0, round($this->tanggal_masuk->diffInDays(now()) / $total * 100)));
    }

    public function sisaHari(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->tanggal_berakhir, false);
    }
}
