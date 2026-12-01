<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PesertaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nomor_urut'         => $this->faker->unique()->numberBetween(1, 999),
            'skuo'               => strtoupper($this->faker->unique()->bothify('SKUO-####')),
            'amanah'             => $this->faker->jobTitle(),
            'urutan'             => $this->faker->numberBetween(1, 100),
            'nama'               => $this->faker->firstName(),
            'nama_lengkap'       => $this->faker->name(),
            'keaktifan_pengurus' => $this->faker->randomElement(['Aktif', 'Tidak Aktif', 'Cukup Aktif']),
            'no_hp'              => $this->faker->optional()->phoneNumber(),
            'domisili'           => $this->faker->optional()->city(),
            'marhalah'           => $this->faker->randomElement(['Mula', 'Wustho', 'Ulya']),
        ];
    }
}
