<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stagiaire_id')->constrained()->onDelete('cascade');
            $table->foreignId('departement_id')->constrained()->onDelete('cascade');
            $table->foreignId('encadrant_id')->constrained()->onDelete('cascade');
            $table->string('theme', 255);
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('duree_jours')->default(0);
            $table->enum('type_stage', ['PFE','PFA','Observation','Immersion','Autre']);
            $table->enum('statut', ['En_attente','En_cours','Terminé','Annulé'])->default('En_attente');
            $table->boolean('convention_signee')->default(false);
            $table->boolean('rapport_remis')->default(false);
            $table->decimal('note_finale', 4, 2)->nullable();
            $table->text('appreciation')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};