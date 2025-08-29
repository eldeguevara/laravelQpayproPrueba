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
        Schema::create('donaciones', function (Blueprint $table) {

            $table->bigIncrements('id_donaciones');

            $table->string('nombre_completo');

            $table->string('correo_electronico', 500);

            $table->string('telefono', 9);

            $table->string('direccion', 500);

            $table->decimal('monto_donacion', 10, 2);

            $table->string('mensaje', 500)->nullable();

            $table->integer('status')->default(1); //1 exitoso y 2 fallo

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('donaciones');
    }
};
