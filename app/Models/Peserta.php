<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'peserta';

    protected $fillable = [
        'nomor_urut',
        'skuo',
        'amanah',
        'urutan',
        'nama',
        'nama_lengkap',
        'keaktifan_pengurus',
        'no_hp',
        'domisili',
        'marhalah',
    ];

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class);
    }
}
