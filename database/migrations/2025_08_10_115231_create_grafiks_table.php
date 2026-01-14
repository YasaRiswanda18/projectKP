<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grafiks', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->integer('pemasukan')->default(0);
            $table->integer('pengeluaran')->default(0);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grafiks');
    }
};
