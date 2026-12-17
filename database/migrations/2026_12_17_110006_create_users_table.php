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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->string("surname", 100);
            $table->string("email", 50)->unique();
            $table->string("password");
            $table->string("phone_num", 9);
            $table->enum("role", ["coordinacion", "voluntariado", "entidad"]);
            //FK below only if role is entidad!
            $table->foreignId("entity_id")->nullable(true)->constrained("entities")->cascadeOnDelete();
            $table->boolean("active");
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
