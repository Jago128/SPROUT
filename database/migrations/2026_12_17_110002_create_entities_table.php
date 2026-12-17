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
        Schema::create('entities', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100);
            $table->string("cif", 9)->unique(true);
            $table->enum("type", ["parroquia", "asociacion", "servicios_sociales", "otra"]);
            $table->string("address", 250);
            $table->string("phone_num", 9);
            $table->string("contact_person", 100);
            $table->unsignedInteger("attended_families");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entities');
    }
};
