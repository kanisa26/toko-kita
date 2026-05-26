<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_produk' => fake()->unique()->sentence(3, false),
            'harga' => fake()->numberBetween(1000, 100000),
            'stok' => fake()->numberBetween(10, 100),
            'deskripsi' => fake()->text(100),
        ];
    }
}
