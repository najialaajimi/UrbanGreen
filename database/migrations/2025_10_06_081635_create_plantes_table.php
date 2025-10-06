<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('plantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('espace_vert_id')->constrained('espaces_verts')->onDelete('cascade');
            $table->string('nom');
            $table->string('espece');
            $table->enum('type', ['arbre', 'arbuste', 'fleur', 'legume', 'plante_aromatique']);
            $table->date('date_plantation');
            $table->text('besoins_entretien')->nullable();
            $table->enum('etat', ['excellent', 'bon', 'moyen', 'mauvais'])->default('bon');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('plantes');
    }
};