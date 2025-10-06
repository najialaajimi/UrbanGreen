<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description');
            $table->foreignId('association_id')->constrained('associations')->onDelete('cascade');
            $table->foreignId('citoyen_id')->nullable()->constrained('citoyens')->onDelete('set null');
            $table->string('localisation');
            $table->enum('statut', ['en_attente', 'actif', 'termine', 'annule'])->default('en_attente');
            $table->integer('objectif_plantes');
            $table->integer('plantes_actuelles')->default(0);
            $table->date('date_creation');
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('projets');
    }
};