<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referencias', function (Blueprint $table) {
            $table->id('IdReferencia');
            $table->string('DescripcionReferencia', 200);
            $table->string('CodigoBarra', 50)->nullable();
            $table->integer('IdMarca')->nullable();
            $table->integer('IdEditorial')->nullable();
            $table->string('AnioEdicion', 10)->nullable();
            $table->integer('IdAutor')->nullable();
            $table->integer('IdCategoria')->nullable();
            $table->integer('IdSubCategoria')->nullable();
            $table->integer('IdProveedor')->nullable();
            $table->integer('IdNivel')->nullable();
            $table->string('Isbn', 50)->nullable();
            $table->decimal('Costo1', 12, 2)->default(0);
            $table->decimal('CostoPromedio', 12, 2)->default(0);
            $table->decimal('UltimoCosto', 12, 2)->default(0);
            $table->decimal('Descuento', 5, 2)->default(0);
            $table->decimal('Pvp', 12, 2)->default(0);
            $table->string('CargaIva', 2)->default('N');
            $table->string('IdUbicacion', 50)->nullable();
            $table->integer('Stock')->default(0);
            $table->string('Estado', 5)->default('A');
            $table->decimal('pvpfinal', 12, 2)->nullable();
            $table->string('aud_usuario_proc', 50)->nullable();
            $table->timestamp('aud_fecha_proc')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referencias');
    }
};
