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
    Schema::table('puestos', function (Blueprint $table) {
        $table->integer('jornada_horas')->default(8)->after('salario_hora'); // Jornada diaria en horas
    });
}

public function down(): void
{
    Schema::table('puestos', function (Blueprint $table) {
        $table->dropColumn('jornada_horas');
    });
}

};
