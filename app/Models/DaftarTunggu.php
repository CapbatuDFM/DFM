<?php

namespace App\Models;

use App\Enums\StatusAntrean;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DaftarTunggu extends Model
{
    use HasFactory;

    protected $table = 'daftar_tunggu';

    protected $fillable = ['calon_penghuni_id', 'tanggal_dp', 'posisi', 'kamar_ditawarkan_id', 'ditawarkan_pada', 'status'];

    protected function casts(): array
    {
        return ['tanggal_dp' => 'date', 'ditawarkan_pada' => 'datetime', 'status' => StatusAntrean::class, 'posisi' => 'integer'];
    }

    public function calonPenghuni(): BelongsTo
    {
        return $this->belongsTo(CalonPenghuni::class);
    }

    public function kamarDitawarkan(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_ditawarkan_id');
    }

    /** Antrean yang masih berjalan (menunggu atau sedang ditawari), urut tanggal DP. */
    public function scopeBerjalan(Builder $query): Builder
    {
        return $query->whereIn('status', [StatusAntrean::Menunggu, StatusAntrean::Ditawarkan])
            ->orderBy('tanggal_dp')
            ->orderBy('id');
    }
}
