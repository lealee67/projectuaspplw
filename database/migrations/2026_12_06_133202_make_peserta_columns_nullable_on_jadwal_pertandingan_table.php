<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_pertandingan', function (Blueprint $table) {
            $table->unsignedBigInteger('peserta_1_id')->nullable()->change();
            $table->unsignedBigInteger('peserta_2_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_pertandingan', function (Blueprint $table) {
            $table->unsignedBigInteger('peserta_1_id')->nullable(false)->change();
            $table->unsignedBigInteger('peserta_2_id')->nullable(false)->change();
        });
    }
};
