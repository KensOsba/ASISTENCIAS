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
       Schema::table('asistencias', function (Blueprint $table) {
    $table->decimal('horas_trabajadas', 5, 2)->nullable()->after('hora_salida');
    $table->decimal('horas_extra', 5, 2)->nullable()->after('horas_trabajadas');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            //
        });
    }
};
