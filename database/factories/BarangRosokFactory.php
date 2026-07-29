<?php

namespace Database\Factories;

use App\Models\BarangRosok;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangRosokFactory extends Factory
{
    protected $model = BarangRosok::class;

    public function definition(): array
    {
        return [
            'nama_barang' => fake()->randomElement(['Kertas HVS', 'Plastik PET', 'Botol Kaca', 'Aluminium', 'Besi']),
            'jenis_barang' => fake()->randomElement(['Kertas', 'Plastik', 'Kaca', 'Logam', 'Lainnya']),
            'berat_kg' => fake()->randomFloat(2, 10, 200),
            'harga_per_kg' => fake()->randomFloat(2, 500, 20000),
            'tanggal_masuk' => now()->subDays(fake()->numberBetween(0, 30)),
            'status' => 'Tersedia',
            'keterangan' => null,
            'input_by' => null,
        ];
    }

    public function terjual(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Terjual',
        ]);
    }
}
