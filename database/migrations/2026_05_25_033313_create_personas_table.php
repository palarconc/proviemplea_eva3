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
    Schema::create('personas', function (Blueprint $table) {
        $table->uuid('id')->primary();

        // Datos privados del talento
        $table->string('email')->unique();
        $table->string('telefono', 20)->nullable();
        $table->string('comprobante_residencia')->nullable();

        // Datos visibles en CV ciego
        $table->string('codigo_talento')->unique();
        $table->text('resumen')->nullable();

        // Formación
        $table->string('nivel_educacional')->nullable();
        $table->string('titulo_carrera')->nullable();
        $table->integer('anio_egreso')->nullable();

        // Experiencia laboral
        $table->integer('anios_experiencia')->default(0);
        $table->json('areas_experiencia')->nullable();

        // Competencias y condiciones laborales
        $table->json('competencias')->nullable();
        $table->string('rango_renta')->nullable();
        $table->string('tipo_jornada')->nullable();
        $table->string('modalidad')->nullable();

        // Cursos e idiomas
        $table->json('cursos')->nullable();
        $table->json('idiomas')->nullable();

        // Información adicional
        $table->text('portafolio_url')->nullable();
        $table->boolean('persona_discapacidad')->default(false);

        // Estado administrativo
        $table->boolean('validado')->default(false);
        $table->boolean('activo')->default(true);
        $table->integer('porcentaje_completitud')->default(0);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
