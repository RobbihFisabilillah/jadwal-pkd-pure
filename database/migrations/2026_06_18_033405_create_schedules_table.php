<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->string('date')->primary();
            $table->json('kantorPagi')->nullable();
            $table->json('kantorMalam')->nullable();
            $table->json('pendawaPagi')->nullable();
            $table->json('pendawaMalam')->nullable();
            $table->json('kentenMalam')->nullable();
            // Cadangan dihapus
            $table->json('libur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};