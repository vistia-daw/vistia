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
        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('nombre_marca', 100)->unique();
            $table->string('nif', 9);
            $table->string('razon_social', 150);
            $table->string('direccion', 255);
            $table->string('correo_contacto', 254);
            $table->text('descripcion_marca');
            $table->string('logo', 255)->nullable();
            $table->decimal('gastos_envio', 6, 2);
            $table->enum('estado_marca', ['Pendiente', 'Aprobada', 'Rechazada'])->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marcas');
    }
};
