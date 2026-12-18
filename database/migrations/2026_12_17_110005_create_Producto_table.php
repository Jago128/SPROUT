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
        Schema::create('Producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId("categoria_id")->constrained("Categoria")->cascadeOnDelete();
            $table->string("nombre", 100);
            $table->enum("unidad", ["kg", "l", "unit"]);
            $table->boolean("perecedero");
            $table->decimal("stock_minimo", 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Producto');
    }
};
