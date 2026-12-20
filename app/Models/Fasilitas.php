<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = ['nama', 'deskripsi', 'foto'];

    public function fotoUrl(): ?string
    {
        return foto_url($this->foto);
    }
}
