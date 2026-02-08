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
            $table->string('neo_reference_id')->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('asteroids', function (Blueprint $table) {
            $table->dropColumn('neo_reference_id');
        });
    }

};
