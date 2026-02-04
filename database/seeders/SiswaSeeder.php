<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SiswaSeeder extends Seeder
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
            // insert data ke table siswa menggunakan Faker 
            DB::table('tbl_siswa')->insert([ 
                'nis' => $datafaker->unique()->numberBetween(10000, 99999), 
                'nama' => $datafaker->name, 
                'kelas' => $datafaker->randomElement([
                    'X RPL A',
                    'X RPL B',
                    'X RPL C',
                    'XI RPL A',
                    'XI RPL C',
                    'XII RPL A',
                    'XII RPL B',
                    'XII RPL C',
                ]), 
                'alamat' => $datafaker->address, 
                'hp' => $datafaker->numerify('08##########'),
            ]); 
        }
    }
}