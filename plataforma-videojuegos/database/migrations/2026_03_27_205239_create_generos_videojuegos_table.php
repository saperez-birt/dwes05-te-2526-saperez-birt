<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('generos_videojuegos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_videojuego');
            $table->unsignedBigInteger('id_genero');
            $table->boolean('es_principal')->default(false);
            $table->integer('orden')->default(0);
            $table->timestamps();

            $table->unique(['id_videojuego', 'id_genero']);

            $table->foreign('id_videojuego')
                ->references('id_videojuego')
                ->on('videojuegos')
                ->onDelete('cascade');

            $table->foreign('id_genero')
                ->references('id_genero')
                ->on('generos')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('generos_videojuegos');
    }
};
