<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instrukturs', function (Blueprint $table) {
            $table->unsignedBigInteger('keahlian_id')->nullable()->after('user_id');
            $table->foreign('keahlian_id')->references('id')->on('keahlians')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('instrukturs', function (Blueprint $table) {
            $table->dropForeign(['keahlian_id']);
            $table->dropColumn('keahlian_id');
        });
    }
};
