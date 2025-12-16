<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('notes')->insert([
            [
                'note_id' => 1,
                'title' => 'Nuevo parche',
                'subtitle' => 'Actualización 1.0',
                'content' => 'Primer lanzamiento de Parkify!',
                'date' => '2025-10-07',
                'img' => '',
                'img_description' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'note_id' => 2,
                'title' => 'Mejoras en el sistema de reservas',
                'subtitle' => 'Actualización 1.1',
                'content' => 'Se implementaron nuevas funcionalidades para reservar garages más rápido.',
                'date' => '2025-10-10',
                'img' => '',
                'img_description' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
