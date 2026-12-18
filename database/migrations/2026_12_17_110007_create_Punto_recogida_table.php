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
        Schema::create('Punto_recogida', function (Blueprint $table) {
            $table->id();
            $table->foreignId("campaign_id")->constrained("Campania")->cascadeOnDelete();
            $table->string("nombre", 150);
            $table->string("direccion", 250);
            //Coords
            $table->decimal("latitud", 8, 2);
            $table->decimal("longitud", 8, 2);
            $table->string("horario");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Punto_recogida');
    }
};
