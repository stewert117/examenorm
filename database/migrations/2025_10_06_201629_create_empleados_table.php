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
    Schema::create('empleados', function (Blueprint $table) {
        
        $table->string('nif')->primary();
        $table->string('nombre');
        $table->string('apellidos');
        $table->integer('num_hijos')->default(0);
        $table->string('tfno')->nullable();
        $table->unsignedBigInteger('departamento_id');

        $table->foreign('departamento_id')
              ->references('id')
              ->on('departamentos')
              ->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
