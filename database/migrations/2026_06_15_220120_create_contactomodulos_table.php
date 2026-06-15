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
        Schema::create('contactomodulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contactos_id')->constrained('contactos');
            $table->foreignId('modulos_id')->constrained('modulos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactomodulos');
    }
};
