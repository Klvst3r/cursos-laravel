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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            //Un post va a pertenecer a un curso
            $table->unsignedBigInteger('course_id');

            $table->string('name'); //nombre del post
            $table->boolean('free')->default(0); //necesitamos saber si es gratis o no el curso, por default no es gratuita 1= gratuita

            $table->timestamps();

            //Referencia de post hacia cursos
            $table->foreign('course_id')->references('id')->on('courses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
