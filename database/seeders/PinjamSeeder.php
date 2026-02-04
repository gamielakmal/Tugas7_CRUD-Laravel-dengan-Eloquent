<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PinjamSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $idsiswa = DB::table('tbl_siswa')->pluck('idsiswa')->toArray();
        $idpetugas = DB::table('tbl_petugas')->pluck('idpetugas')->toArray();

        if (empty($idsiswa) || empty($idpetugas)) {
            return;
        }

        for ($i = 1; $i <= 50; $i++) {
            DB::table('tbl_pinjam')->insert([
                'idsiswa'    => $faker->randomElement($idsiswa),
                'idpetugas'  => $faker->randomElement($idpetugas),
                'waktupinjam'=> $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}
