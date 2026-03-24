<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(){
            Schema::create('dato_matriculas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('historial_matricula_id')->constrained()->onDelete('cascade');
                $table->string('programa');
                $table->integer('inscritos')->default(0);
                $table->integer('dual')->default(0);
                // ESTAS SON LAS DOS LÍNEAS QUE DEBEN ESTAR:
                $table->integer('bajas_temporales')->default(0);
                $table->integer('bajas_definitivas')->default(0);
                
                $table->timestamps();
            });
        }

    public function down(): void
    {
        Schema::dropIfExists('dato_matriculas');
    }
};