<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partisipasi_pemilu', function (Blueprint $table) {
            $table->id();
                      $table->string('tingkat_partisipasi')->nullable();
          
           $table->integer('jumlah_tps')->nullable();
            $table->integer('jumlah_desa')->nullable();
            $table->integer('jumlah_dpt')->nullable();
            $table->string('kecamatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('partisipasi_pemilu', function (Blueprint $table) {
            $table->string('jumlah_tps')->nullable()->change();
            $table->string('jumlah_desa')->nullable()->change();
            $table->string('Jumlah_dpt')->nullable()->change();
        });
    }
};