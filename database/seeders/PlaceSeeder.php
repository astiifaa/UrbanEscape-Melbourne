<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Place;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            [
                'name' => 'Federation Square',
                'category' => 'tourism',
                'location' => 'Melbourne CBD',
                'description' => 'Iconic public space in the heart of Melbourne',
                'price' => 0,
                'contact' => '(03) 9655 1900',
                'address' => 'Corner Swanston & Flinders Streets, Melbourne VIC 3000',
            ],
            [
                'name' => 'Queen Victoria Market',
                'category' => 'shopping',
                'location' => 'Melbourne CBD',
                'description' => 'Historic landmark and vibrant shopping destination',
                'price' => 0,
                'contact' => '(03) 9320 5822',
                'address' => '513 Elizabeth St, Melbourne VIC 3000',
            ],
            [
                'name' => 'Lygon Street',
                'category' => 'culinary',
                'location' => 'Carlton',
                'description' => 'Famous Italian restaurant strip',
                'price' => 50,
                'contact' => '-',
                'address' => 'Lygon Street, Carlton VIC 3053',
            ],
            [
                'name' => 'Melbourne Zoo',
                'category' => 'tourism',
                'location' => 'Parkville',
                'description' => 'Australias oldest zoo with diverse wildlife',
                'price' => 42,
                'contact' => '1300 966 784',
                'address' => 'Elliott Avenue, Parkville VIC 3052',
            ],
            [
                'name' => 'Chin Chin',
                'category' => 'culinary',
                'location' => 'Melbourne CBD',
                'description' => 'Modern Thai restaurant',
                'price' => 60,
                'contact' => '(03) 8663 2000',
                'address' => '125 Flinders Lane, Melbourne VIC 3000',
            ],
        ];

        foreach ($places as $place) {
            Place::create($place);
        }
    }
}
