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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('tipo');
            $table->text('concepto');
            $table->decimal('monto', 10, 2);
            $table->string('comp_ruc')->nullable();
            $table->string('comp_serie')->nullable();
            $table->string('comp_numero')->nullable();
            $table->foreignId('reunions_id')->constrained('reunions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};
