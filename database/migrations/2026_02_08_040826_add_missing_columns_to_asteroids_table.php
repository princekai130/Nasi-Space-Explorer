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
        Schema::table('asteroids', function (Blueprint $table) {
            if (!Schema::hasColumn('asteroids', 'name')) {
                $table->string('name')->after('neo_reference_id');
            }

            if (!Schema::hasColumn('asteroids', 'diameter')) {
                $table->double('diameter')->nullable();
            }

            if (!Schema::hasColumn('asteroids', 'miss_distance')) {
                $table->double('miss_distance')->nullable();
            }

            if (!Schema::hasColumn('asteroids', 'velocity')) {
                $table->double('velocity')->nullable();
            }

            if (!Schema::hasColumn('asteroids', 'hazardous')) {
                $table->boolean('hazardous')->default(false);
            }

            if (!Schema::hasColumn('asteroids', 'approach_date')) {
                $table->date('approach_date')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('asteroids', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'diameter',
                'miss_distance',
                'velocity',
                'hazardous',
                'approach_date',
            ]);
        });
    }

};
