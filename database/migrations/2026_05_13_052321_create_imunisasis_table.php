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
        Schema::create('imunisasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('balita_id')
                  ->constrained('balitas')
                  ->onDelete('cascade');

            $table->string('jenis_imunisasi');

            $table->date('tanggal_imunisasi');

            $table->enum('status', ['Sudah', 'Belum'])
                  ->default('Belum');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imunisasis');
    }
};