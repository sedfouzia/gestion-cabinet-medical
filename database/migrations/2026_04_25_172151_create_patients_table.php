<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->date('date_naissance');
            $table->enum('sexe', ['Homme', 'Femme']);
            $table->string('telephone', 20)->nullable();
            $table->string('email', 150)->nullable()->unique();
            $table->string('adresse')->nullable();
            $table->text('antecedents')->nullable();
            $table->string('groupe_sanguin', 5)->nullable();
            $table->string('mutuelle', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('patients'); }
};

    /**
     * Reverse the migrations.
     *
     * @return void
     */
   
