<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pendaftaran_id')
            ->unique()
            ->constrained('pendaftaran')
            ->cascadeOnDelete();

        $table->decimal('jumlah_bayar', 12, 2);
        $table->string('bukti_pembayaran');
        $table->string('status', 20)->default('lunas');

        $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
