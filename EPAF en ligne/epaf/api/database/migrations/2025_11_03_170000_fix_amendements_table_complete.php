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
            // Champs principaux
            $table->string('NoPolice')->nullable()->after('id');
            $table->string('NoAmendement')->unique()->nullable()->after('NoPolice');
            
            // Champs du formulaire CreatePrime
            $table->string('NIU')->nullable()->after('statut_id');
            $table->unsignedBigInteger('partenaire_id')->nullable()->after('NIU');
            $table->unsignedBigInteger('intermediaire')->nullable()->after('partenaire_id');
            
            // Informations de transport
            $table->string('Paysdepart')->nullable();
            $table->string('LieuSejour')->nullable();
            $table->integer('DureeSejour')->nullable();
            $table->string('NomTransporteur')->nullable();
            $table->string('NomNavire')->nullable();
            $table->string('TypeNavire')->nullable();
            $table->string('TypeTransport')->nullable();
            $table->string('LieuChargement')->nullable();
            $table->string('LieuDechargement')->nullable();
            $table->unsignedBigInteger('module_id')->nullable();
            
            // Informations de marchandise
            $table->text('Designation')->nullable();
            $table->string('Nature')->nullable();
            $table->string('Specifictes')->nullable();
            $table->string('Conditionnement')->nullable();
            $table->text('DescriptionConditionnement')->nullable();
            $table->decimal('ValeurDevise', 15, 2)->nullable();
            $table->string('Unite')->nullable(); // Devise
            $table->decimal('poids', 10, 2)->nullable();
            $table->string('NumeroBL')->nullable();
            $table->string('Marque')->nullable();
            
            // Informations de garantie et dates
            $table->unsignedBigInteger('garantie_id')->nullable();
            $table->date('DateDebut')->nullable();
            $table->date('DateFin')->nullable();
            $table->integer('Duree')->nullable();
            
            // Informations de l'utilisateur (si création de compte)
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
            $table->unsignedBigInteger('departement_id')->nullable();
            $table->string('AssureVille')->nullable();
            $table->unsignedBigInteger('type_assure_id')->nullable();
            
            // Champs additionnels utiles
            $table->string('NomAssure')->nullable();
            
            // Indexes pour performances
            $table->index('NoPolice');
            $table->index('NoAmendement');
            $table->index('statut_id');
            $table->index('user_id');
            $table->index('partenaire_id');
            
            // Foreign keys
            $table->foreign('partenaire_id')->references('id')->on('partenaires')->onDelete('set null');
            $table->foreign('garantie_id')->references('id')->on('garanties')->onDelete('set null');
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
            // Supprimer les foreign keys
            $table->dropForeign(['partenaire_id']);
            $table->dropForeign(['garantie_id']);
            
            // Supprimer les indexes
            $table->dropIndex(['NoPolice']);
            $table->dropIndex(['NoAmendement']);
            $table->dropIndex(['statut_id']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['partenaire_id']);
            
            // Supprimer les colonnes
            $table->dropColumn([
                'NoPolice', 'NoAmendement', 'NIU', 'partenaire_id', 'intermediaire',
                'Paysdepart', 'LieuSejour', 'DureeSejour', 'NomTransporteur', 'NomNavire',
                'TypeNavire', 'TypeTransport', 'LieuChargement', 'LieuDechargement', 'module_id',
                'Designation', 'Nature', 'Specifictes', 'Conditionnement', 'DescriptionConditionnement',
                'ValeurDevise', 'Unite', 'poids', 'NumeroBL', 'Marque',
                'garantie_id', 'DateDebut', 'DateFin', 'Duree',
                'username', 'email', 'mobile', 'password',
                'AssureNom', 'AssureRaisonSocial', 'AssureRCCM', 'AssureNIU', 'AssureActivite',
                'AssureAdresse', 'AssureBP', 'AssurePays', 'departement_id', 'AssureVille',
                'type_assure_id', 'NomAssure'
            ]);
        });
    }
};

