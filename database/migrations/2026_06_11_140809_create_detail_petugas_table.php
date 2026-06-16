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
        Schema::create('detail_petugas', function (Blueprint $table) {
            $table->id('iddetail_petugas');
            $table->foreignId('id_petugas')->constrained('petugas');
            $table->foreignId('id_kategori')->constrained('kategori');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_petugas');
    }
};
