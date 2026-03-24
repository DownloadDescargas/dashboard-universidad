<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('dato_escolars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('historial_escolar_id')->constrained('historial_escolars')->onDelete('cascade');
            $table->string('programa');
            $table->integer('aprobados')->default(0);
            $table->integer('reprobados')->default(0);
            $table->integer('desercion')->default(0);
            $table->integer('egresados')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dato_escolars');
    }
};
