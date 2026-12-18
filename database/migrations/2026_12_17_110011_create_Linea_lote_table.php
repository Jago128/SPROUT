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
        Schema::create('Linea_lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId("lote_id")->constrained("Lote")->cascadeOnDelete();
            $table->foreignId("producto_id")->constrained("Producto")->cascadeOnDelete();
            $table->decimal("cantidad", 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Linea_lote');
    }
};
