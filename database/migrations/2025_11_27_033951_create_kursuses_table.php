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
        Schema::create('kursuses', function (Blueprint $table) {
            $table->increments('id_kursus');
            $table->unsignedInteger('instruktur_id');
            $table->foreign('instruktur_id')->references('id_instruktur')->on('instrukturs')->onDelete('cascade');
            $table->string('judul');
            $table->text('deskripsi')->nullable(false);
            $table->integer('durasi');
            $table->string('hari');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kursuses');
    }
};