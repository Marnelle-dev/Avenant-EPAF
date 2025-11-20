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
        Schema::create('amendements_historique', function (Blueprint $table) {
            $table->id();
            $table->string('NoPolice');                    // Numéro de police du contrat
            $table->string('NoAmendement');                // Numéro de l'amendement
            $table->string('champ_modifie');               // Nom du champ modifié (ex: 'poids', 'ValeurDevise', 'Designation')
            $table->text('valeur_avant')->nullable();      // Valeur avant modification
            $table->text('valeur_apres')->nullable();      // Valeur après modification
            $table->string('type_modification');            // Type de modification ('creation', 'modification', 'soumission', 'validation', 'rejet')
            $table->unsignedBigInteger('user_id');         // Utilisateur qui a effectué la modification
            $table->text('commentaire')->nullable();       // Commentaire optionnel sur la modification
            $table->timestamps();                          // created_at et updated_at
            
            // Index pour optimiser les requêtes
            $table->index(['NoPolice', 'NoAmendement']);
            $table->index('champ_modifie');
            $table->index('type_modification');
            $table->index('user_id');
            $table->index('created_at');
            
            // Clés étrangères
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amendements_historique');
    }
};
