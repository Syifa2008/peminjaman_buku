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
        Schema::table('books', function (Blueprint $table) {
            // Cek apakah field tahun_terbit sudah ada
            if (!Schema::hasColumn('books', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->after('penerbit');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Hapus tahun_terbit
            $table->dropColumn('tahun_terbit');
        });
    }
};
