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
        Schema::create('Donacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId("entidad_id")->constrained("Entidad")->cascadeOnDelete();
            $table->foreignId("donante_id")->nullable(true)->constrained("Donante")->cascadeOnDelete();
            $table->foreignId("campania_id")->nullable(true)->constrained("Campania")->cascadeOnDelete();
            //User who registers
            $table->foreignId("usuario_id")->constrained("Usuario")->cascadeOnDelete();
            $table->date("fecha");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Donacion');
    }
};
