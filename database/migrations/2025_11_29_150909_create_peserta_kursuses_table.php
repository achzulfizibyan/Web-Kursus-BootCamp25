<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_kursuses', function (Blueprint $table) {

            // Primary key mengikuti pola peserta & kursus (increments = INT)
            $table->increments('id_peserta_kursus');

            // Foreign key mengikuti tipe data tabel yang sudah ada
            $table->unsignedInteger('peserta_id');
            $table->unsignedInteger('kursus_id');

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();

            // Foreign key peserta
            $table->foreign('peserta_id')
                ->references('id_peserta')
                ->on('pesertas')
                ->onDelete('cascade');

            // Foreign key kursus
            $table->foreign('kursus_id')
                ->references('id_kursus')
                ->on('kursuses')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_kursuses');
    }
};