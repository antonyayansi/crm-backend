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
        Schema::create('empresaclientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresas_id')->constrained('empresas');
            $table->foreignId('clientes_id')->constrained('clientes');
            $table->date('fecha_inicio');
            $table->string('cargo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresaclientes');
    }
};
