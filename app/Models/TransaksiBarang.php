<?php

namespace App\Models;

use App\Enums\JenisTransaksi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiBarang extends Model
{
    use HasFactory;

    protected $table = 'transaksi_barang';

    protected $fillable = ['barang_id', 'jenis', 'jumlah', 'tanggal', 'keterangan', 'permintaan_kebersihan_id', 'dicatat_oleh'];

    protected function casts(): array
    {
        return ['jenis' => JenisTransaksi::class, 'tanggal' => 'date', 'jumlah' => 'integer'];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function permintaanKebersihan(): BelongsTo
    {
        return $this->belongsTo(PermintaanKebersihan::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
