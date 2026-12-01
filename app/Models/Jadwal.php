<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'nama_organisasi',
        'mph_ke',
        'mode',
        'tanggal',
        'hari',
        'status',
        'selesai_at',
    ];

    protected $casts = [
        'tanggal'    => 'date',
        'selesai_at' => 'datetime',
    ];

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class);
    }

    public function getTautanPresensiAttribute(): string
    {
        return url('/presensi/' . $this->id);
    }
}
