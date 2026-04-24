<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Drop kondisi column if it exists
            if (Schema::hasColumn('books', 'kondisi')) {
                $table->dropColumn('kondisi');
            }
            
            // Add tahun_terbit column if it doesn't exist
            if (!Schema::hasColumn('books', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->after('penerbit');
            }
            
            // Drop old tahun column if it exists and tahun_terbit exists
            if (Schema::hasColumn('books', 'tahun') && Schema::hasColumn('books', 'tahun_terbit')) {
                $table->dropColumn('tahun');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Add back kondisi column
            if (!Schema::hasColumn('books', 'kondisi')) {
                $table->string('kondisi')->nullable();
            }
            
            // Add back tahun column if tahun_terbit doesn't exist
            if (!Schema::hasColumn('books', 'tahun')) {
                $table->integer('tahun')->nullable();
            }
        });
    }
};
