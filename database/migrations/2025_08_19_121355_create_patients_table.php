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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->enum('genre', ['M', 'F']);
            $table->text('adresse')->nullable();
            $table->string('telephone');
            $table->string('email')->unique()->nullable();
            $table->text('antecedents_medicaux')->nullable();
            $table->string('groupe_sanguin')->nullable();
            $table->string('numero_securite_sociale')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
