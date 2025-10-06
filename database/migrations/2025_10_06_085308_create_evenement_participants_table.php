<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('evenement_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evenement_id')->constrained()->onDelete('cascade');
            $table->foreignId('citoyen_id')->constrained()->onDelete('cascade');
            $table->enum('statut', ['en_attente', 'confirme', 'refuse'])->default('confirme');
            $table->timestamps();
            
            $table->unique(['evenement_id', 'citoyen_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('evenement_participants');
    }
};