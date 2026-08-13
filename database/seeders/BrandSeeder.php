<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('brand')->insert([[
            'name' => 'Brand 1',
            'image' => 'brand1.jpg',
            'description' => 'Description for Brand 1',
            'status' => true,
        ],
        [
            'name' => 'Brand 2',
            'image' => 'brand2.jpg',
            'description' => 'Description for Brand 2',
            'status' => true,
        ],
        [
            'name' => 'Brand 3',
            'image' => 'brand3.jpg',
            'description' => 'Description for Brand 3',
            'status' => true,
        ],
        [
            'name' => 'Brand 4',
            'image' => 'brand4.jpg',
            'description' => 'Description for Brand 4',
            'status' => true,
        ],
        [
            'name' => 'Brand 5',
            'image' => 'brand5.jpg',
            'description' => 'Description for Brand 5',
            'status' => true,
        ],
        [
            'name' => 'Brand 6',
            'image' => 'brand6.jpg',
            'description' => 'Description for Brand 6',
            'status' => true,
        ],
        [
            'name' => 'Brand 7',
            'image' => 'brand7.jpg',
            'description' => 'Description for Brand 7',
            'status' => true,
        ],
        [
            'name' => 'Brand 8',
            'image' => 'brand8.jpg',
            'description' => 'Description for Brand 8',
            'status' => true,
        ],
        [
            'name' => 'Brand 9',
            'image' => 'brand9.jpg',
            'description' => 'Description for Brand 9',
            'status' => true,
        ],
        [
            'name' => 'Brand 10',
            'image' => 'brand10.jpg',
            'description' => 'Description for Brand 10',
            'status' => true,
        ],
         [
            'name' => 'Brand 11',
            'image' => 'brand11.jpg',
            'description' => 'Description for Brand 11',
            'status' => true,
        ],
        ]
        );
    }
}
