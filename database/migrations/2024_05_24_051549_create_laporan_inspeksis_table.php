<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporanInspeksisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporan_inspeksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inspeksi_id');
            $table->unsignedBigInteger('daerah_id');
            $table->longText('foto');
            $table->timestamps();

            $table->foreign('daerah_id')->references('id')->on('daerah')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('inspeksi_id')->references('id')->on('inspeksi')->onDelete('cascade')->onUpdate('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('laporan_inspeksi');
    }
}
