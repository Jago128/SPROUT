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
        Schema::create('Lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId("entidad_id")->constrained("Entidad")->cascadeOnDelete();
            $table->foreignId("usuario_id")->constrained("Usuario")->cascadeOnDelete();
            $table->date("fecha_entrega");
            $table->enum("estado", ["preparacion", "listo", "entregado", "cancelado"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Lote');
    }
};
