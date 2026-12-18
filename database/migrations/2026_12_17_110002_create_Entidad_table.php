<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Entidad', function (Blueprint $table) {
            $table->id();
            $table->string("nombre", 100);
            $table->string("cif", 9)->unique(true);
            $table->enum("tipo", ["parroquia", "asociacion", "servicios_sociales", "otra"]);
            $table->string("direccion", 250);
            $table->string("telefono", 9);
            $table->string("persona_contacto", 100);
            $table->unsignedInteger("familias_atendidas");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Entidad');
    }
};
