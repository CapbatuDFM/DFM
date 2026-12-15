<?php

namespace App\Models;

use App\Enums\StatusSewa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Sewa extends Model
{
    use HasFactory;

    protected $table = 'sewa';

    protected $fillable = ['penghuni_id', 'kamar_id', 'tanggal_masuk', 'tanggal_keluar', 'harga_sewa', 'status'];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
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

    /**
     * Kontrak dihitung tahunan dari tanggal masuk (12 bulan), diperpanjang otomatis
     * selama sewa masih aktif.
     */
    public function kontrakBerakhir(): Carbon
    {
        $akhir = $this->tanggal_masuk->copy()->addYear();

        while ($akhir->isPast() && $this->status === StatusSewa::Aktif) {
            $akhir->addYear();
        }

        return $this->tanggal_keluar ?? $akhir;
    }

    /** Bulan ke-berapa dalam kontrak berjalan (1–12). */
    public function bulanKontrakBerjalan(): int
    {
        $mulai = $this->kontrakBerakhir()->copy()->subYear();

        return min(12, max(1, (int) $mulai->diffInMonths(now()) + 1));
    }
}
