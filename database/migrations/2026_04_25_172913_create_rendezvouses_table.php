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
        Schema::create('rendezvous', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('heure');
            $table->string('motif')->nullable();
            $table->enum('statut', ['attente','planifie', 'confirme', 'annule', 'termine'])->default('attente');
            $table->integer('duree')->default(30)->comment('durée en minutes');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['date', 'heure']);
        });
    }

    public function down(): void { Schema::dropIfExists('rendezvous'); }
};

    /**
     * Reverse the migrations.
     *
     * @return void
     */
 
;
