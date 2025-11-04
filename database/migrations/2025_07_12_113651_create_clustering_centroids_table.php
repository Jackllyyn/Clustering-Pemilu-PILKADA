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
        Schema::create('clustering_centroids', function (Blueprint $table) {
            $table->id();
            $table->string('nama_klaster');
            $table->integer('jumlah_desa');
            $table->integer('total_tps');
            $table->integer('total_partisipasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clustering_centroids');
    }
};