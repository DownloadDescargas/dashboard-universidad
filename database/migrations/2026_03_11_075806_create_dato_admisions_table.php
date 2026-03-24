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
    Schema::create('dato_admisions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('historial_archivo_id')->constrained('historial_archivos')->onDelete('cascade');
        $table->string('programa');
        $table->integer('examen');
        $table->integer('renoes');
        $table->integer('uaem_gem');
        $table->integer('pase_directo');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dato_admisions');
    }
};
