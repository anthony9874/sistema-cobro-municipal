<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('numero_correlativo');
            $table->smallInteger('anio');
            $table->string('numero_recibo', 20);
            $table->foreignId('contribuyente_id')->constrained('contribuyentes')->onDelete('restrict');
            $table->foreignId('usuario_id')->constrained('users')->onDelete('restrict');
            $table->enum('estado', ['pagado', 'anulado'])->default('pagado');
            $table->string('periodo_desde', 30);
            $table->string('periodo_hasta', 30);
            $table->tinyInteger('meses_pagados');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('mora_intereses', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            $table->datetime('fecha_emision');
            $table->date('ultimo_dia_pago');
            $table->text('motivo_anulacion')->nullable();
            $table->foreignId('usuario_anulacion')->nullable()->constrained('users')->onDelete('restrict');
            $table->datetime('fecha_anulacion')->nullable();
            $table->timestamps();
            $table->unique(['numero_correlativo', 'anio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos');
    }
};