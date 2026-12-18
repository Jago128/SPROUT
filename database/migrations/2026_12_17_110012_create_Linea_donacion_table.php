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
        Schema::create('Linea_donacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId("donacion_id")->constrained("Donacion")->cascadeOnDelete();
            $table->foreignId("producto_id")->constrained("Producto")->cascadeOnDelete();
            $table->decimal("cantidad", 8, 2);
            $table->date("fecha_caducidad")->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Linea_donacion');
    }
};
