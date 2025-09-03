<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Pesanans = [
            [
                'id_paket' => 1,
                'nama_lengkap' => 'Ahmad Fauzi',
                'no_ktp' => '1234567890123456',
                'no_hp' => '081234567890',
                'email' => 'fauzi"gmail.com',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'jumlah_orang' => 2,
                'status_pembayaran' => 'lunas',
                'tanggal_pemesanan' => '2024-10-01',
            ],
            [
                'id_paket' => 2,
                'nama_lengkap' => 'Siti Aminah',
                'no_ktp' => '6543210987654321',
                'no_hp' => '089876543210',
                'email' => 'siti"gmail.com',
                'alamat' => 'Jl. Sudirman No. 20, Bandung',
                'jumlah_orang' => 1,
                'status_pembayaran' => 'pending',
                'tanggal_pemesanan' => '2024-10-05',
            ],
        ];
        DB::table('pesanans')->insert($Pesanans);
    }
}
