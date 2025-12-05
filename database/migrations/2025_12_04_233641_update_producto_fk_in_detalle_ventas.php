<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalle_ventas', function (Blueprint $table) {
            // 1. Eliminar FK actual
            $table->dropForeign(['producto_id']);

            // 2. Asegurar que la columna permita NULL
            $table->unsignedBigInteger('producto_id')->nullable()->change();

            // 3. Crear nueva FK sin eliminar ventas
            $table->foreign('producto_id')
                  ->references('id')
                  ->on('productos')
                  ->nullOnDelete(); // ON DELETE SET NULL
        });
    }

    public function down(): void
    {
        Schema::table('detalle_ventas', function (Blueprint $table) {
            $table->dropForeign(['producto_id']);

            // revertir a NOT NULL si antes lo era
            $table->unsignedBigInteger('producto_id')->nullable(false)->change();

            $table->foreign('producto_id')
                  ->references('id')
                  ->on('productos')
                  ->cascadeOnDelete(); // volver al estado anterior
        });
    }
};
