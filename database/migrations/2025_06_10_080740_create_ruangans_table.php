<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('setup_ruangan', function (Blueprint $table) {
            $table->id('id_ruangan');
            $table->string('kode_ruangan');
            $table->string('nama_ruangan');
            $table->foreignId('id_gedung')->constrained()->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_product')->constrained()->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruangans');
    }
};
