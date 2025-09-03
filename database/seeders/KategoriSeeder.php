<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Umroh Reguler',
                'deskripsi' => 'Paket umroh reguler dengan fasilitas standar.',
            ],
            [
                'nama_kategori' => 'Umroh VIP',
                'deskripsi' => 'Paket umroh dengan fasilitas VIP dan layanan eksklusif.',
            ],
            [
                'nama_kategori' => 'Haji Plus',
                'deskripsi' => 'Paket haji plus dengan layanan tambahan dan kenyamanan lebih.',
            ],
        ];
        DB::table('kategoris')->insert($kategoris);
    }
}
