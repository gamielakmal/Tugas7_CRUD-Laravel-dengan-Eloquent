<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PetugasSeeder extends Seeder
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
            // insert data ke table petugas menggunakan Faker 
            DB::table('tbl_petugas')->insert([ 
                'nip' => $datafaker->unique()->numberBetween(10000, 99999), 
                'namapetugas' => $datafaker->name. $faker->randomElement([' S.Kom', ' S.Pd', ' S.T']), 
                'hp_petugas' => $datafaker->numerify('08##########'),
            ]); 
        }
    }
}
