<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->timestamp('cerrado_p1_en')->nullable();
            $table->timestamp('cerrado_p2_en')->nullable();
            $table->timestamp('cerrado_p3_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->dropColumn(['cerrado_p1_en', 'cerrado_p2_en', 'cerrado_p3_en']);
        });
    }
};