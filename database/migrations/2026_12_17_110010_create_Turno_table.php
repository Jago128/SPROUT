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
        Schema::create('Turno', function (Blueprint $table) {
            $table->id();
            $table->foreignId("punto_recogida_id")->nullable(true)->constrained("Punto_recogida")->cascadeOnDelete();
            $table->date("fecha");
            $table->time("hora_inicio");
            $table->time("hora_fin");
            $table->enum("tarea", ["almacen", "recogida", "reparto"]);
            $table->unsignedInteger("plazas");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Turno');
    }
};
