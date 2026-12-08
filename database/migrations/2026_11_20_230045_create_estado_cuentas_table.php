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
        Schema::create('estado_cuentas', function (Blueprint $table) {
            $table->id();
            $table->string('mes')->unique();
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('diez_por_ciento', 12, 2)->default(0);
            $table->date('fecha_reporte')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estado_cuentas');
    }
};
