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
        Schema::create('Usuario', function (Blueprint $table) {
            $table->id();
            $table->string("nombre", 100);
            $table->string("apellidos", 150);
            $table->string("email", 50)->unique();
            $table->string("password");
            $table->string("telefono", 9);
            $table->enum("rol", ["coordinacion", "voluntariado", "entidad"]);
            //FK below only if role is entidad!
            $table->foreignId("entidad_id")->nullable(true)->constrained("Entidad")->cascadeOnDelete();
            $table->boolean("activo");
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Usuario');
    }
};
