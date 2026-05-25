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
    Schema::create('contacto_solicitados', function (Blueprint $table) {
        $table->uuid('id')->primary();

        // Relación con empresa y talento
        $table->foreignUuid('empresa_id')
              ->constrained('empresas')
              ->onDelete('cascade');

        $table->foreignUuid('persona_id')
              ->constrained('personas')
              ->onDelete('cascade');

        // Estado del proceso de contacto
        $table->string('estado')->default('pendiente');
        // Estados posibles:
        // pendiente, contactado, entrevista, seleccionado, no-seleccionado, proceso-cerrado

        // Seguimiento administrativo
        $table->text('notas_admin')->nullable();
        $table->timestamp('fecha_contacto')->nullable();
        $table->timestamp('fecha_entrevista')->nullable();
        $table->timestamp('fecha_resultado')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacto_solicitados');
    }
};
