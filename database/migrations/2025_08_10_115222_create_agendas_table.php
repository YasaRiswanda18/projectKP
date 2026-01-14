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
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('waktu', 50); // FIXED: Changed from time() to string()
            $table->string('lokasi');
            $table->text('kegiatan'); // FIXED: Changed from string() to text() for longer content
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
