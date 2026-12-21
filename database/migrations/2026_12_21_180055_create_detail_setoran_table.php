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
    Schema::create('detail_setoran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('setoran_id')->constrained('setoran')->cascadeOnDelete();
        $table->foreignId('jenis_kertas_id')->constrained('jenis_kertas')->restrictOnDelete();
        $table->decimal('berat_estimasi', 8, 2);
        $table->decimal('berat_aktual', 8, 2)->nullable();
        $table->unsignedBigInteger('subtotal')->default(0);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_setoran');
    }
};
