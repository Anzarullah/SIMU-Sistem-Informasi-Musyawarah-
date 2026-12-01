<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalFactory extends Factory
{
    public function definition(): array
    {
        $tanggal  = $this->faker->dateTimeBetween('-1 year', '+1 year');
        $hariIndo = [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
            'Sunday'    => 'Minggu',
        ];

        return [
            'nama_organisasi' => $this->faker->company(),
            'mph_ke'          => $this->faker->numberBetween(1, 50),
            'mode'            => $this->faker->randomElement(['Online', 'Offline']),
            'tanggal'         => $tanggal->format('Y-m-d'),
            'hari'            => $hariIndo[$tanggal->format('l')],
            'status'          => $this->faker->randomElement(['Selesai', 'Belum']),
            'selesai_at'      => null,
        ];
    }
}
