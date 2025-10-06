<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('citoyen_id')->constrained('citoyens')->onDelete('cascade');
            $table->foreignId('projet_id')->constrained('projets')->onDelete('cascade');
            $table->date('date_participation');
            $table->enum('role', ['benevole', 'coordinateur', 'expert', 'participant']);
            $table->enum('statut', ['en_attente', 'confirme', 'refuse', 'termine'])->default('en_attente');
            $table->integer('heures_contribuees')->default(0);
            $table->text('commentaires')->nullable();
            $table->timestamps();
            
            $table->unique(['citoyen_id', 'projet_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('participations');
    }
};