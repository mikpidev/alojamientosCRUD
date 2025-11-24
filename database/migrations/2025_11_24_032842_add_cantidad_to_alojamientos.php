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
        Schema::table('alojamientos', function (Blueprint $table) {
            //agregar columna cantidad
            $table->integer('cantidad')->nextAfter('descripcion')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alojamientos', function (Blueprint $table) {
            //
        });
    }
};
