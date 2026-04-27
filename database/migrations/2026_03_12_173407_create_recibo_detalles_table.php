<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibo_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recibo_id')->constrained('recibos')->onDelete('cascade');
            $table->foreignId('concepto_id')->constrained('conceptos')->onDelete('restrict');
            $table->foreignId('tarifa_id')->constrained('tarifas')->onDelete('restrict');
            $table->decimal('precio_unit', 8, 2);
            $table->tinyInteger('meses');
            $table->decimal('monto', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibo_detalles');
    }
};