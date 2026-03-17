<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'Montréal','Laval','Longueuil','Brossard','Terrebonne',
            'Repentigny','Blainville','Mirabel','Saint-Jérôme',
            'Mascouche','Boisbriand','Rosemère','Chambly',
            'Saint-Eustache','Candiac'
        ];
    
        foreach ($cities as $city) {
            \App\Models\City::factory()->create(['name' => $city]);
        }
    }
}
