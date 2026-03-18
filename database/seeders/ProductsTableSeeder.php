<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'id' => 0,
                'name' => 'niente di particolare',
                'img' => 'img1.jpg',
                'description' => 'una descrizione con niente di particolare',
                'qta' => 5,
                'price' => 100,
            ],
            [
                'id' => 1,
                'name' => 'un po particolare',
                'img' => 'img2.jpg',
                'description' => 'una descrizione con niente di particolare',
                'qta' => 7,
                'price' => 500,
            ],
            [
                'id' => 2,
                'name' => 'non particolare',
                'img' => 'img3.jpg',
                'description' => 'una descrizione con niente di particolare',
                'qta' => 10,
                'price' => 1000,
            ],
            [
                'id' => 3,
                'name' => 'particolare',
                'img' => 'img2.jpg',
                'description' => 'una descrizione con niente di particolare',
                'qta' => 15,
                'price' => 2000,
            ],
            [
                'id' => 4,
                'name' => 'decisamente particolareparticolare',
                'img' => 'img1.jpg',
                'description' => 'una descrizione con niente di particolare',
                'qta' => 20,
                'price' => 50000,
            ],
        ]);
    }
}
