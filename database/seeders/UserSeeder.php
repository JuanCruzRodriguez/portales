<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        DB::table('users')->insert([
            [
                'name' => 'Juan',
                'email' => 'juan@usuario.com',
                'password' => Hash::make('usuario123'),
                'role' => 'user',
            ],
            [
                'name' => 'Maria',
                'email' => 'maria@usuario.com',
                'password' => Hash::make('usuario123'),
                'role' => 'user',
            ],
        ]);
    }
}
