<?php

namespace App\Models;

use App\Enums\StatusVerifikasiDp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranDp extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_dp';

    protected $fillable = ['calon_penghuni_id', 'jumlah', 'tanggal_bayar', 'bukti_transfer', 'status_verifikasi', 'diverifikasi_oleh'];

    protected function casts(): array
    {
        return ['jumlah' => 'decimal:2', 'tanggal_bayar' => 'date', 'status_verifikasi' => StatusVerifikasiDp::class];
    }

    public function calonPenghuni(): BelongsTo
    {
        return $this->belongsTo(CalonPenghuni::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
