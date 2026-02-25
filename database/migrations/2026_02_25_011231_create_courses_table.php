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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            //Campos necesarios
            $table->unsignedBigInteger('user_id'); // Que usuario ha creado este curso
            $table->unsignedBigInteger('category_id'); // a que categoria pertenece este curso

            $table->string('name'); // Nombre del curso
            $table->string('slug'); // slot
            $table->string('img'); //imagen
            $table->text('description'); //Descripcion del curso

            $table->timestamps();

            //Necesitamos validar la relación necesaria

            //Vamos a decir que vamosa trabajar con usuarios, con el id de usuarios
            $table->foreign('user_id')->references('id')->on('users'); // el metodo foreing, referemnces on

            // Categoria trabaja con la tabla de categorias.
            $table->foreign('category_id')->references('id')->on('categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
