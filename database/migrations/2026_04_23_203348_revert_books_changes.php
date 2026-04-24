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
            // Hapus field yang ditambahkan
            $table->dropColumn(['kode_buku', 'foto', 'tahun_terbit']);
            
            // Tambahkan kembali field yang dihapus
            $table->string('no')->after('id');
            $table->string('penerbit')->after('penulis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Hapus field yang dikembalikan
            $table->dropColumn(['no', 'penerbit']);
            
            // Tambahkan kembali field yang dihapus
            $table->string('kode_buku')->after('id');
            $table->string('foto')->nullable()->after('judul');
            $table->integer('tahun_terbit')->after('penulis');
        });
    }
};
