<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');            // Ejemplo: "Ático de lujo en el centro"
            $table->text('description');      // Descripción detallada
            $table->string('city');           // Sevilla, Madrid, etc.
            $table->string('address');        // Calle Falsa 123
            $table->decimal('price_per_night', 8, 2); // Precio con decimales
            $table->integer('capacity');      // Cuántas personas caben
            $table->boolean('is_available')->default(true); // Si está activo para alquilar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
