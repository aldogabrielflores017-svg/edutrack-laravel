<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->string('dia')->nullable()->after('id_institucion');
            $table->time('hora_inicio')->nullable()->after('dia');
            $table->time('hora_fin')->nullable()->after('hora_inicio');
            $table->string('aula')->nullable()->after('hora_fin');
        });
    }

    public function down(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->dropColumn(['dia', 'hora_inicio', 'hora_fin', 'aula']);
        });
    }
};