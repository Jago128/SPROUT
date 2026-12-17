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
        Schema::create('pickup_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId("campaign_id")->constrained("campaigns")->cascadeOnDelete();
            $table->string("name", 150);
            $table->string("address", 250);
            //Coords
            $table->decimal("latitude", 8, 2);
            $table->decimal("length", 8, 2);
            $table->string("timetable");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pickup_points');
    }
};
