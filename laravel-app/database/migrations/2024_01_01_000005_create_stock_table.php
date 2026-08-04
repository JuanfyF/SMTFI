<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock', function (Blueprint $table) {
            $table->integer('IdAlmacen');
            $table->integer('IdReferencia');
            $table->decimal('Cantidad', 12, 2)->default(0);
            $table->decimal('CostoPromedio', 12, 2)->default(0);
            $table->string('aud_usuario_proc', 50)->nullable();
            $table->primary(['IdAlmacen', 'IdReferencia']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
