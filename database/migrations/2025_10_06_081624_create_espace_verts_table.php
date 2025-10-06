<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('espaces_verts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projets')->onDelete('cascade');
            $table->string('nom');
            $table->enum('type', ['jardin_communautaire', 'parc', 'verger_urbain', 'toit_vert', 'jardin_vertical']);
            $table->decimal('superficie', 8, 2);
            $table->string('adresse');
            $table->date('date_creation');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('espaces_verts');
    }
};