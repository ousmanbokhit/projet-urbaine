<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stagiaires', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('cin', 20)->unique();
            $table->date('date_naissance');
            $table->string('telephone', 20)->nullable();
            $table->string('email')->unique()->nullable();
            $table->text('adresse')->nullable();
            $table->string('photo')->nullable();
            $table->enum('niveau_etude', ['Bac','Licence','Master','Ingénieur','Doctorat','Technicien']);
            $table->string('etablissement', 150);
            $table->string('specialite', 150);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stagiaires');
    }
};