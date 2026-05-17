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
        Schema::table('articles', function (Blueprint $table) {
            // Cek apakah kolom image_url sudah ada, jika belum maka tambahkan
            if (!Schema::hasColumn('articles', 'image_url')) {
                $table->string('image_url')->nullable()->after('title');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Jika migrasi ini di-rollback, hapus kolom image_url
            if (Schema::hasColumn('articles', 'image_url')) {
                $table->dropColumn('image_url');
            }
        });
    }
};