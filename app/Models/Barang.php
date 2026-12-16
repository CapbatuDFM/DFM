<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = ['nama_barang', 'kategori', 'satuan', 'stok', 'stok_minimum'];

    protected function casts(): array
    {
        return ['stok' => 'integer', 'stok_minimum' => 'integer'];
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiBarang::class)->latest('tanggal')->latest('id');
    }

    public function stokMenipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function scopeMenipis(Builder $query): Builder
    {
        return $query->where('stok', '<=', DB::raw('stok_minimum'));
    }
}
