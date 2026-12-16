<?php

namespace App\Models;

use App\Enums\StatusSewa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penghuni extends Model
{
    use HasFactory;

    protected $table = 'penghuni';

    protected $fillable = ['user_id', 'calon_penghuni_id', 'nik', 'alamat_asal', 'kontak_darurat', 'no_darurat', 'foto_ktp'];

    /** NIK disimpan terenkripsi (UU PDP); tampilan baca-saja memakai nikTersamar(). */
    protected function casts(): array
    {
        return ['nik' => 'encrypted'];
    }

    /** Mis. "3273********0011", atau null jika NIK kosong. */
    public function nikTersamar(): ?string
    {
        if (blank($this->nik)) {
            return null;
        }

        return substr($this->nik, 0, 4).str_repeat('*', 8).substr($this->nik, -4);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function calonPenghuni(): BelongsTo
    {
        return $this->belongsTo(CalonPenghuni::class);
    }

    public function sewa(): HasMany
    {
        return $this->hasMany(Sewa::class)->latest('tanggal_masuk');
    }

    public function sewaAktif(): HasOne
    {
        return $this->hasOne(Sewa::class)->where('status', StatusSewa::Aktif)->latestOfMany();
    }

    public function laporanKerusakan(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class);
    }

    public function permintaanKebersihan(): HasMany
    {
        return $this->hasMany(PermintaanKebersihan::class);
    }
}
