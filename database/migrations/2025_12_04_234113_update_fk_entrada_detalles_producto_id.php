<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entrada_detalles', function (Blueprint $table) {
            // 1. Eliminar FK actual
            $table->dropForeign(['producto_id']);

            // 2. Convertir columna en NULLABLE
            $table->unsignedBigInteger('producto_id')->nullable()->change();

            // 3. Crear la nueva FK sin eliminar entradas
            $table->foreign('producto_id')
                  ->references('id')
                  ->on('productos')
                  ->nullOnDelete(); // ON DELETE SET NULL
        });
    }

    public function down(): void
    {
        Schema::table('entrada_detalles', function (Blueprint $table) {
            $table->dropForeign(['producto_id']);

            // volver a NOT NULL si antes lo era
            $table->unsignedBigInteger('producto_id')->nullable(false)->change();

            $table->foreign('producto_id')
                  ->references('id')
                  ->on('productos')
                  ->onDelete('cascade'); // restaurar comportamiento anterior
        });
    }
};
