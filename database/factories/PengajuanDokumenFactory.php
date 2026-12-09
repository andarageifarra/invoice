<?php

namespace Database\Factories;

use App\Models\PengajuanDokumen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengajuanDokumen>
 */
class PengajuanDokumenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'periode' => now()->format('Y-m'),
            'nomor' => fake()->unique()->numberBetween(1, 100000),
        ];
    }
}
