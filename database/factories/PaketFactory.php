<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Paket>
 */
class PaketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_paket' => $this->faker->sentence,
            'id_kategori' => $this->faker->numberBetween(1, 5),
            'deskripsi' => $this->faker->paragraphs(3, true),
            'harga' => $this->faker->numberBetween(1000000, 10000000),
            'durasi' => $this->faker->numberBetween(5, 15) . ' hari',
            'img' => $this->faker->imageUrl(640, 480, 'travel', true),
            'status' => $this->faker->randomElement(['tersedia', 'penuh']),
            'sisa_kursi' => $this->faker->numberBetween(0, 50),
            'tanggal_keberangkatan' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'tanggal_kembali' => $this->faker->dateTimeBetween('+1 week', '+1 year +1 week')->format('Y-m-d'),
            'fasilitas' => $this->faker->sentence,
        ];
    }
}
