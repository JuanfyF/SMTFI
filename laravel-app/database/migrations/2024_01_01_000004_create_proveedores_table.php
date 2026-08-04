<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id('IdProveedor');
            $table->string('RUC', 20);
            $table->string('DescripcionProveedor', 200);
            $table->string('Direccion', 200)->nullable();
            $table->integer('IdCiudad')->nullable();
            $table->string('Email', 100)->nullable();
            $table->string('Telefonos', 50)->nullable();
            $table->string('EstadoProveedor', 5)->default('A');
            $table->string('aud_usuario_proc', 50)->nullable();
            $table->timestamp('aud_fecha_proc')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
