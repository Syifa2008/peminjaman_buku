<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {

            if (!Schema::hasColumn('books', 'judul')) {
                $table->string('judul')->nullable();
            }

            if (!Schema::hasColumn('books', 'penulis')) {
                $table->string('penulis')->nullable();
            }

            if (!Schema::hasColumn('books', 'penerbit')) {
                $table->string('penerbit')->nullable();
            }

            if (!Schema::hasColumn('books', 'tahun')) {
                $table->integer('tahun')->nullable();
            }

            if (!Schema::hasColumn('books', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->nullable();
            }

            if (!Schema::hasColumn('books', 'stok')) {
                $table->integer('stok')->nullable();
            }
        });
    }

    public function down(): void
    {
        // tidak perlu rollback
    }
};