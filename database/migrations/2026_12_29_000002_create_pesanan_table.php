<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_customer');
            $table->string('tipe_customer')->default('Perseorangan');
            $table->string('metode')->default('Pick Up');
            $table->string('area');
            $table->text('alamat');
            $table->string('jenis_bahan');
            $table->decimal('berat', 10, 2);
            $table->unsignedBigInteger('estimasi_nilai')->default(0);
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
