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
        Schema::create('planets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('english_name')->nullable();
            $table->string('type'); // planet, moon, dwarf
            $table->float('gravity')->nullable();
            $table->float('radius')->nullable();
            $table->float('density')->nullable();
            $table->integer('moons')->default(0);
            $table->string('image_url')->nullable();
            $table->boolean('published')->default(true);
            $table->string('source')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planets');
    }
};
