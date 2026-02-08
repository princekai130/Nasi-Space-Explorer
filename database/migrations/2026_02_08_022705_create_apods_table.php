<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asteroids', function (Blueprint $table) {
            $table->id();
            $table->string('neo_id')->unique();
            $table->string('name');
            $table->date('date');
            $table->float('diameter');
            $table->float('miss_distance');
            $table->float('velocity');
            $table->boolean('hazardous');
            $table->boolean('highlighted')->default(false);
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apods');
    }
};
