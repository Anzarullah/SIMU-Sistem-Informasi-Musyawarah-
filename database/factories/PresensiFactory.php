<?php
namespace Database\Factories;

use App\Models\Jadwal;
use App\Models\Peserta;
use Illuminate\Database\Eloquent\Factories\Factory;

class PresensiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'peserta_id'       => Peserta::factory(),
            'jadwal_id'        => Jadwal::factory(),
            'nama'             => $this->faker->name(),
            'skuo_cabang'      => strtoupper($this->faker->bothify('SKUO-####')),
            'status_kehadiran' => $this->faker->randomElement(['Hadir', 'Tidak Hadir', 'Izin']),
            'waktu_pengisian'  => $this->faker->dateTimeThisYear(),
        ];
    }
}
