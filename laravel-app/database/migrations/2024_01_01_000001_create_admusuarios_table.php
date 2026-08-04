<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admusuarios', function (Blueprint $table) {
            $table->id('IdUsuario');
            $table->string('UserName', 50);
            $table->string('Password', 255);
            $table->string('Nombres', 100)->nullable();
            $table->string('Apellidos', 100)->nullable();
            $table->string('CedulaUsuario', 20)->nullable();
            $table->string('Email', 100)->nullable();
            $table->integer('IdArea')->nullable();
            $table->integer('IdTipoUsuario')->nullable();
            $table->string('Telefonos', 50)->nullable();
            $table->string('Direccion', 200)->nullable();
            $table->date('FechaNacimiento')->nullable();
            $table->string('LugarNacimiento', 100)->nullable();
            $table->string('IdEstado', 5)->default('A');
            $table->string('aud_usuario_proc', 50)->nullable();
            $table->timestamp('aud_fecha_proc')->nullable();
            $table->integer('IdRol')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admusuarios');
    }
};
