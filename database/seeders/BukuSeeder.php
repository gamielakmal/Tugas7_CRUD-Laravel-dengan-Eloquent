<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $penerbitIds = DB::table('tbl_penerbit')->pluck('idpenerbit')->toArray();
        $penulisIds  = DB::table('tbl_penulis')->pluck('idpenulis')->toArray();

        // safety check
        if (empty($penerbitIds) || empty($penulisIds)) {
            $this->command->warn('Seeder Buku dibatalkan: data penerbit / penulis kosong');
            return;
        }

        for ($i = 1; $i <= 50; $i++) {
            DB::table('tbl_buku')->insert([
                'kodebuku'   => 'BK-' . $faker->unique()->numberBetween(1000, 9999),
                'judul' => $faker->randomElement([
                    'Pemrograman Web',
                    'Android Studio',
                    'Visual Studio C#',
                    'Basis Data MySQL',
                    'Matematika',
                    'Pemrograman C++',
                    'Produk Kreatif Kewirausahaan',
                    'Rekayasa Perangkat Lunak',
                    'Kisah Cinta Aku dan Dia...',
                    'IPA',
                    'IPS',
                    '3726 MDPL',
                    'Dilan 1990'
                ]),
                'stok'       => $faker->numberBetween(1, 50),
                'idpenerbit' => $faker->randomElement($penerbitIds),
                'idpenulis'  => $faker->randomElement($penulisIds),
            ]);
        }
    }
}
