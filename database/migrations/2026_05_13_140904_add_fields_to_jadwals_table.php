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
    Schema::table('jadwals', function (Blueprint $table) {
        // kalau mau tambah kolom, taruh di sini
        // contoh:
        // $table->string('catatan')->nullable();
    });
}

public function down(): void
{
    Schema::table('jadwals', function (Blueprint $table) {
        // rollback kalau perlu
        // $table->dropColumn('catatan');
    });
}
};
