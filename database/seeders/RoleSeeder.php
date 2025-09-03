<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Roles = [
            [
                'role_name' => 'admin',
                'description' => 'administrator',
            ],
            [
                'role_name' => 'user',
                'description' => 'jamaah',
            ],
        ];
        DB::table('roles')->insert($Roles);
    }
}
