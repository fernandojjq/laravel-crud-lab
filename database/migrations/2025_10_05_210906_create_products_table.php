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
        Schema::create('products', function (Blueprint $table) {
        $table->id(); // Columna para el ID (autoincremental)
        $table->string('description'); // Columna para la descripción
        $table->double('price', 8, 2); // Columna para el precio (8 dígitos en total, 2 decimales)
        $table->integer('stock'); // Columna para la cantidad en stock
        $table->timestamps(); // Crea las columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
