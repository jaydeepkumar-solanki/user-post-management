<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country = [
            ['id' => '1', 'country' => 'India'],
            ['id' => '2', 'country' => 'United States'],
            ['id' => '3', 'country' => 'Australia'],
            ['id' => '4', 'country' => 'Canada'],
            ['id' => '5', 'country' => 'Germany']
        ];

        Country::insert($country);
    }
}
