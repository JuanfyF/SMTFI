<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('IdCliente');
            $table->integer('IdTipoDocumento')->nullable();
            $table->string('CedulaRUC', 20);
            $table->string('Apellidos', 100);
            $table->string('Nombres', 100);
            $table->string('NombreComercial', 200)->nullable();
            $table->date('FechaNacimiento')->nullable();
            $table->string('Telefonos', 50)->nullable();
            $table->string('Direccion', 200)->nullable();
            $table->string('Ciudad', 100)->nullable();
            $table->string('Pais', 50)->nullable();
            $table->string('Email', 100)->nullable();
            $table->string('Estado', 5)->default('A');
            $table->string('aud_usuario_proc', 50)->nullable();
            $table->timestamp('aud_fecha_proc')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
