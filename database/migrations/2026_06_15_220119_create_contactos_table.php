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
        Schema::create('contactos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('tipo');
            $table->string('estado_comercial')->nullable();
            $table->integer('prioridad')->default(0);
            $table->string('sistema_actual')->nullable();
            $table->decimal('presupuesto', 10, 2)->nullable();
            $table->text('resumen')->nullable();
            $table->text('dolor')->nullable();
            $table->text('tarea')->nullable();
            $table->text('objeciones')->nullable();
            $table->decimal('probabilidad', 10, 2)->nullable();
            $table->decimal('monto', 10, 2)->nullable();
            $table->text('comentarios')->nullable();
            $table->foreignId('clientes_id')->constrained('clientes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
