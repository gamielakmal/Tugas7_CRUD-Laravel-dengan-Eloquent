<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Schema::create('tbl_pinjam', function (Blueprint $table) {
        //     $table->engine = 'InnoDB';

        //     $table->increments('idpinjam');
        //     $table->unsignedInteger('idsiswa');
        //     $table->unsignedInteger('idpetugas');
        //     $table->time('waktupinjam');

        //     $table->timestamps();
        //     $table->softDeletes();

        //     // Foreign key ke tbl_siswa
        //     $table->foreign('idsiswa')
        //           ->references('idsiswa')
        //           ->on('tbl_siswa')
        //           ->onDelete('cascade');

        //     // Foreign key ke tbl_petugas
        //     $table->foreign('idpetugas')
        //           ->references('idpetugas')
        //           ->on('tbl_petugas')
        //           ->onDelete('cascade');
        // });

    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjam');
    }
};