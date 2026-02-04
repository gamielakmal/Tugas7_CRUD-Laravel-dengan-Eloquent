<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PenerbitSeeder extends Seeder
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
            // insert data ke table penerbit menggunakan Faker 
            DB::table('tbl_penerbit')->insert([
                'namapenerbit' => $datafaker->randomElement([
                    'Gramedia Pustaka Utama',
                    'Erlangga',
                    'Andi Publisher',
                    'Mizan',
                    'Bentang Pustaka',
                    'Deepublish',
                    'GagasMedia',
                    'Informatika',
                    'Luxima',
                    'Media Kita'
                ]), 
                'kota' => $datafaker->randomElement([
                    'Jakarta',
                    'Bandung',
                    'Yogyakarta',
                    'Surabaya',
                    'Malang',
                    'Semarang',
                    'Solo',
                    'Depok',
                    'Bekasi',
                    'Tangerang'
                ]), 
                'isbn' => $datafaker->numerify('978-#########'),
            ]); 
        }
    }
}
