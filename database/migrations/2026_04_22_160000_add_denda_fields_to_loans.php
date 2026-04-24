<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // Add denda fields if they don't exist
            if (!Schema::hasColumn('loans', 'denda')) {
                $table->decimal('denda', 10, 2)->default(0);
            }
            
            if (!Schema::hasColumn('loans', 'denda_status')) {
                $table->string('denda_status')->default('lunas')->after('denda');
            }
            
            if (!Schema::hasColumn('loans', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_pinjam');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $columns_to_drop = ['denda', 'denda_status'];
            foreach ($columns_to_drop as $column) {
                if (Schema::hasColumn('loans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
