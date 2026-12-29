<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerja_sama', function (Blueprint $table) {
            $table->id();
            $table->string('instansi');
            $table->string('pic');
            $table->string('whatsapp', 30);
            $table->string('volume');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerja_sama');
    }
};
