<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            $table->string('nro_recibo_caja', 50)->nullable();
            $table->string('estado', 20)->default('pendiente')->change();
        });
    }

    public function down(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            $table->dropColumn('nro_recibo_caja');
        });
    }
};