<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('merk');
            $table->string('jenis', 20)->default('EDP')->after('deskripsi');
            $table->unsignedSmallInteger('ukuran_ml')->default(100)->after('jenis');
            $table->string('gambar')->nullable()->after('ukuran_ml');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'jenis', 'ukuran_ml', 'gambar']);
        });
    }
};
