<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      DB::table('products')->insert([
        [
            'name'=> 'Boné',
            'price'=>25,
            'description' => 'Apenas um boné',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [

            'name'=> 'Camiseta',
            'price'=>50,
            'description' => 'Uma camisate de algodão muito confortável',
            'created_at' => now(),
            'updated_at' => now(),

        ],
        [
      
            'name'=> 'Calça Baggy',
            'price'=>80,
            'description' => 'Calça basica muito confortável',
            'created_at' => now(),
            'updated_at' => now(),
        ]
            
    ]);
}
}
