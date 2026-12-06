<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\State;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $state = [
            ['id' => '1', 'country_id' => '1','state' => 'Delhi'],
            ['id' => '2', 'country_id' => '2','state' => 'California'],
            ['id' => '3', 'country_id' => '3','state' => 'Wales'],
            ['id' => '4', 'country_id' => '4','state' => 'Ontario'],
            ['id' => '5', 'country_id' => '5','state' => 'Berlin']
        ];

        State::insert($state);
    }
}
