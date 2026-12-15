<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nama', 'email', 'no_hp', 'password', 'role', 'status_aktif', 'wajib_ganti_sandi'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'status_aktif' => 'boolean',
            'wajib_ganti_sandi' => 'boolean',
        ];
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class);
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class)->latest();
    }

    public function isPemilik(): bool
    {
        return $this->role === Role::Pemilik;
    }

    public function isPenjaga(): bool
    {
        return $this->role === Role::Penjaga;
    }

    public function isPenyewa(): bool
    {
        return $this->role === Role::Penyewa;
    }

    /** Pemilik dan penjaga memakai panel admin (pemilik = generalisasi penjaga). */
    public function isPengelola(): bool
    {
        return $this->isPemilik() || $this->isPenjaga();
    }

    /** Inisial untuk avatar, mis. "Rizky Pratama" → "RP". */
    public function inisial(): string
    {
        return collect(preg_split('/\s+/', trim($this->nama)))
            ->filter()
            ->take(2)
            ->map(fn (string $kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    }

    /** Halaman awal setelah login, sesuai peran. */
    public function halamanAwal(): string
    {
        return $this->isPenyewa() ? route('penyewa.beranda') : route('admin.dashboard');
    }

    /** Simpan No. HP sebagai angka saja berawalan 0, mis. "+62 812-3301-1043" → "081233011043". */
    public static function normalisasiNoHp(?string $noHp): ?string
    {
        if (blank($noHp)) {
            return null;
        }

        $angka = preg_replace('/\D+/', '', $noHp);

        return str_starts_with($angka, '62') ? '0'.substr($angka, 2) : $angka;
    }

    /** Email untuk reset sandi lewat email (hanya pemilik yang memakai fitur ini). */
    public function getEmailForPasswordReset(): string
    {
        return (string) $this->email;
    }
}
