<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PenulisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 50; $i++)
        { 
            // insert data ke table penulis menggunakan Faker 
            DB::table('tbl_penulis')->insert([ 
                'namapenulis' => $datafaker->name, 
                'hppenulis' => $datafaker->numerify('08##########'),
            ]); 
        }
    }
}
