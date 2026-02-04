<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_buku', function (Blueprint $table) {
            $table->increments('idbuku');
            $table->string('kodebuku');
            $table->string('judul');
            $table->string('stok');

            $table->unsignedInteger('idpenerbit');
            $table->unsignedInteger('idpenulis');

            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('idpenerbit')->references('idpenerbit')->on('tbl_penerbit')->onDelete('cascade');
            $table->foreign('idpenulis')->references('idpenulis')->on('tbl_penulis')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_buku');
    }
};