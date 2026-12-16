<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = ['nama', 'deskripsi', 'foto'];

    /**
     * URL foto fasilitas. Foto bawaan kos disimpan di public/images,
     * foto hasil unggah di disk public (storage).
     */
    public function fotoUrl(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'images/')) {
            return is_file(public_path($this->foto)) ? asset($this->foto) : null;
        }

        return asset('storage/'.$this->foto);
    }
}
