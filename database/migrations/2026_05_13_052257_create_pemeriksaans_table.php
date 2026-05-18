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
    Schema::create('pemeriksaans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('balita_id')
            ->constrained('balitas')
            ->onDelete('cascade');

        $table->double('berat_badan');
        $table->double('tinggi_badan');
        $table->double('lingkar_kepala');

        $table->string('status_gizi');

        $table->date('tanggal_periksa');

        $table->text('catatan')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};