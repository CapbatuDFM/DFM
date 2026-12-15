<?php

namespace App\Models;

use App\Enums\StatusSurvei;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalSurvei extends Model
{
    use HasFactory;

    protected $table = 'jadwal_survei';

    protected $fillable = ['calon_penghuni_id', 'tanggal', 'jam', 'catatan', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'status' => StatusSurvei::class];
    }

    public function calonPenghuni(): BelongsTo
    {
        return $this->belongsTo(CalonPenghuni::class);
    }

    /** Jam dalam format "09.00". */
    public function jamTampil(): string
    {
        return str_replace(':', '.', substr((string) $this->jam, 0, 5));
    }
}
