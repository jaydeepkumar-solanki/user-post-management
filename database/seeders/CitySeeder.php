<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $city = [
            ['id' => '1', 'state_id' => '1','city' => 'New Delhi'],
            ['id' => '2', 'state_id' => '2','city' => 'San Francisco'],
            ['id' => '3', 'state_id' => '3','city' => 'Sydney'],
            ['id' => '4', 'state_id' => '4','city' => 'Toronto'],
            ['id' => '5', 'state_id' => '5','city' => 'Berlin']
        ];

        City::insert($city);
    }
}
