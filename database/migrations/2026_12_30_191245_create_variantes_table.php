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
        Schema::create('variantes', function (Blueprint $table) {
            $table->id();
            $table->string('talla', 10);
            $table->string('color', 30);
            $table->decimal('precio', 6, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->foreignId('producto_id')->constrained()->cascadeOnDelete();
            $table->unique(['talla', 'producto_id', 'color']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variantes');
    }
};
