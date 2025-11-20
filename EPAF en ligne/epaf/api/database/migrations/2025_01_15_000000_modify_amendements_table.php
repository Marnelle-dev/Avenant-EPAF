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
    public function up()
    {
        Schema::table('amendements', function (Blueprint $table) {
            // Supprimer les colonnes existantes qui ne correspondent pas à notre logique
            $table->dropForeign(['contrat_id']);
            $table->dropColumn(['contrat_id', 'data_avant', 'data_apres']);
            
            // Ajouter la référence au contrat via le numéro de police
            $table->string('NoPolice')->after('id'); // Numéro de police du contrat à amender
            $table->string('NoAmendement')->after('NoPolice')->unique(); // Numéro unique de l'amendement (ex: AMC100001190723-AM)
            
            // Ajouter tous les champs du formulaire CreatePrime
            // Informations de base
            $table->string('NIU')->nullable(); // NIU de l'assuré
            $table->string('partenaire')->nullable(); // Type de partenaire (2, 4, 5)
            $table->string('partenaire_id')->nullable(); // ID du partenaire sélectionné
            $table->string('intermediaire')->nullable(); // ID de l'intermédiaire
            
            // Informations de transport
            $table->string('Paysdepart')->nullable();
            $table->string('LieuSejour')->nullable();
            $table->string('DureeSejour')->nullable();
            $table->string('NomTransporteur')->nullable();
            $table->string('NomNavire')->nullable();
            $table->string('TypeNavire')->nullable();
            $table->string('TypeTransport')->nullable();
            $table->string('LieuChargement')->nullable();
            $table->string('LieuDechargement')->nullable();
            $table->string('module_id')->nullable(); // Type de module (1, 2, 3, 4)
            
            // Informations de marchandise
            $table->string('Designation')->nullable();
            $table->string('Nature')->nullable();
            $table->string('Specifictes')->nullable();
            $table->string('Conditionnement')->nullable();
            $table->string('DescriptionConditionnement')->nullable();
            $table->decimal('ValeurDevise', 15, 2)->nullable();
            $table->string('Unite')->nullable(); // Devise
            $table->decimal('poids', 10, 2)->nullable();
            $table->string('NumeroBL')->nullable();
            $table->string('Marque')->nullable();
            
            // Informations de garantie et dates
            $table->string('garantie_id')->nullable();
            $table->date('DateDebut')->nullable();
            $table->date('DateFin')->nullable();
            $table->string('Duree')->nullable();
            
            // Informations de l'utilisateur
            $table->string('username')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->string('password')->nullable();
            
            // Informations de l'assuré (remplies automatiquement)
            $table->string('AssureNom')->nullable();
            $table->string('AssureRaisonSocial')->nullable();
            $table->string('AssureRCCM')->nullable();
            $table->string('AssureNIU')->nullable();
            $table->string('AssureActivite')->nullable();
            $table->string('AssureAdresse')->nullable();
            $table->string('AssureBP')->nullable();
            $table->string('AssurePays')->nullable();
            $table->string('departement_id')->nullable();
            $table->string('AssureVille')->nullable();
            $table->string('type_assure_id')->nullable();
            
            // Ajouter un index sur NoPolice pour les performances
            $table->index('NoPolice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('amendements', function (Blueprint $table) {
            // Restaurer les colonnes supprimées
            $table->unsignedBigInteger('contrat_id');
            $table->longText('data_avant');
            $table->longText('data_apres');
            $table->foreign('contrat_id')->references('id')->on('contrats')->onDelete('cascade');
            
            // Supprimer les nouvelles colonnes
            $table->dropColumn([
                'NoPolice', 'NoAmendement', 'NIU', 'partenaire', 'partenaire_id', 'intermediaire',
                'Paysdepart', 'LieuSejour', 'DureeSejour', 'NomTransporteur', 'NomNavire',
                'TypeNavire', 'TypeTransport', 'LieuChargement', 'LieuDechargement', 'module_id',
                'Designation', 'Nature', 'Specifictes', 'Conditionnement', 'DescriptionConditionnement',
                'ValeurDevise', 'Unite', 'poids', 'NumeroBL', 'Marque', 'garantie_id',
                'DateDebut', 'DateFin', 'Duree', 'username', 'email', 'mobile', 'password',
                'AssureNom', 'AssureRaisonSocial', 'AssureRCCM', 'AssureNIU', 'AssureActivite',
                'AssureAdresse', 'AssureBP', 'AssurePays', 'departement_id', 'AssureVille', 'type_assure_id'
            ]);
        });
    }
}; 