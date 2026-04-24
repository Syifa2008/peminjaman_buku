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
        // Buat tabel categories dulu
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori');
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });
        }

        // Buat tabel books
        if (!Schema::hasTable('books')) {
            Schema::create('books', function (Blueprint $table) {
                $table->id();
                $table->string('kode_buku');
                $table->string('judul');
                $table->string('penulis')->nullable();
                $table->string('penerbit')->nullable();
                $table->integer('tahun')->nullable();
                $table->string('kategori')->nullable();
                $table->string('kondisi');
                $table->integer('stok');
                $table->foreignId('category_id')->nullable();
                $table->timestamps();
            });
        }

        // Buat tabel pengembalian
        if (!Schema::hasTable('pengembalian')) {
            Schema::create('pengembalian', function (Blueprint $table) {
                $table->id();
                $table->foreignId('loan_id');
                $table->string('kondisi');
                $table->string('status_pengembalian');
                $table->date('tanggal_pengembalian');
                $table->integer('jumlah_kembali')->default(0);
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('books');
        Schema::dropIfExists('categories');
    }
};
