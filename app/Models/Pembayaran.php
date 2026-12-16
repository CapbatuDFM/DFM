<?php

namespace App\Models;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = ['tagihan_id', 'tanggal_bayar', 'jumlah', 'metode', 'bukti_transfer', 'status_verifikasi', 'alasan_tolak', 'diverifikasi_oleh', 'no_kuitansi'];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'jumlah' => 'decimal:2',
            'metode' => MetodeBayar::class,
            'status_verifikasi' => StatusPembayaran::class,
        ];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
