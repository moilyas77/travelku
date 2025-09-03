<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JamaahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Jamaahs = [
            [
                'id_pesanan' => 1,
                'nama_lengkap' => 'Ahmad Fauzi',
                'no_ktp' => '1234567890123456',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'dokumen' => 'dokumen_fauzi.pdf',
            ],
            [
                'id_pesanan' => 2,
                'nama_lengkap' => 'Siti Aminah',
                'no_ktp' => '6543210987654321',
                'no_hp' => '089876543210',
                'alamat' => 'Jl. Sudirman No. 20, Bandung',
                'dokumen' => 'dokumen_siti.pdf',
            ],
        ];
        DB::table('jamaahs')->insert($Jamaahs);
    }
}
