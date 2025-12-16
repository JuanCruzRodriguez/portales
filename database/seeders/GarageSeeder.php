<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GarageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('garages')->insert([
            [
                'title' => 'Garage Tito',
                'address' => 'Charcas 4195',
                'latitude' => '-34.58438080343894',
                'longitude' => '-58.42192715767178',
                'price_hour' => 5000,
                'capacity' => 30,
                'available_spots' => 12,
                'open_time' => '08:00',
                'close_time' => '00:00',
                'phone' => 48317899,
                'description' => 'Gran aparcamiento en zona céntrica',
                'img' => '' ,
                'img_description' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        DB::table('garage_user')->insert([
            [
                'user_id' => 2,
                'garage_id' => 1,
                'start_date' => now(),
                'end_date' => now()->addDays(1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
