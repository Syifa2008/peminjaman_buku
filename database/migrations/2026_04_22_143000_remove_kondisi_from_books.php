<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Hapus field kondisi jika ada
            if (Schema::hasColumn('books', 'kondisi')) {
                $table->dropColumn('kondisi');
            }
            
            // Hapus field lain yang tidak perlu
            $columns_to_drop = ['merk', 'lokasi', 'jurusan', 'tanggal'];
            foreach ($columns_to_drop as $column) {
                if (Schema::hasColumn('books', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        // Tidak perlu rollback
    }
};
