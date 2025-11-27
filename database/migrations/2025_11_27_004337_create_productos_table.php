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
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // ID autoincremental
            $table->string('nombre'); // Nombre del producto (String)
            $table->text('descripcion')->nullable(); // Descripción (Texto largo, opcional)
            $table->decimal('precio', 8, 2); // Precio (Decimal con 2 decimales)
            $table->integer('stock')->default(0); // Stock (Entero, por defecto 0)
            $table->timestamps(); // Created_at y Updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};