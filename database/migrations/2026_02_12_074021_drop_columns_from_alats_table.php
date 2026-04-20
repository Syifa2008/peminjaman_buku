<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->dropColumn(['kode_alat', 'merk', 'lokasi', 'jurusan']);
        });
    }

    public function down(): void
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->string('kode_alat')->nullable();
            $table->string('merk')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('jurusan')->nullable();
        });
    }
};

