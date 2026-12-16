<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeKamar extends Model
{
    use HasFactory;

    protected $table = 'tipe_kamar';

    protected $fillable = ['nama_tipe', 'ukuran', 'harga_bulanan', 'deskripsi', 'fasilitas', 'foto'];

    protected function casts(): array
    {
        return ['harga_bulanan' => 'decimal:2'];
    }

    public function kamar(): HasMany
    {
        return $this->hasMany(Kamar::class);
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    /** @return list<string> */
    public function daftarFasilitas(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->fasilitas))));
    }
}
