<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ingredients', function (Blueprint $table) {
            // Perkiraan umur simpan (hari) untuk mengisi tanggal kedaluwarsa
            // otomatis saat tambah cepat; pengguna tetap bisa mengubahnya.
            $table->unsignedInteger('shelf_life_days')->default(5)->after('estimated_price');
        });
    }

    public function down(): void
    {
        Schema::table('ingredients', function (Blueprint $table) {
            $table->dropColumn('shelf_life_days');
        });
    }
};
