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
            // AJOUTER SEULEMENT les nouveaux champs (sans supprimer les existants)
            if (!Schema::hasColumn('amendements', 'NoAmendement')) {
                $table->string('NoAmendement')->unique()->after('id');
            }
            if (!Schema::hasColumn('amendements', 'NoPolice')) {
                $table->string('NoPolice')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'NIU')) {
                $table->string('NIU')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'partenaire_id')) {
                $table->unsignedBigInteger('partenaire_id')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'Designation')) {
                $table->string('Designation')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'Nature')) {
                $table->string('Nature')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'Conditionnement')) {
                $table->string('Conditionnement')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'DescriptionConditionnement')) {
                $table->text('DescriptionConditionnement')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'ValeurDevise')) {
                $table->decimal('ValeurDevise', 15, 2)->after('id');
            }
            if (!Schema::hasColumn('amendements', 'Unite')) {
                $table->string('Unite')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'poids')) {
                $table->decimal('poids', 10, 2)->after('id');
            }
            if (!Schema::hasColumn('amendements', 'Marque')) {
                $table->string('Marque')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'garantie_id')) {
                $table->unsignedBigInteger('garantie_id')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'DateDebut')) {
                $table->date('DateDebut')->after('id');
            }
            if (!Schema::hasColumn('amendements', 'DateFin')) {
                $table->date('DateFin')->after('id');
            }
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
            // Supprimer seulement les nouveaux champs ajoutés
            $table->dropColumn([
                'NoAmendement', 'NoPolice', 'NIU', 'partenaire_id',
                'Designation', 'Nature', 'Conditionnement', 'DescriptionConditionnement',
                'ValeurDevise', 'Unite', 'poids', 'Marque', 'garantie_id',
                'DateDebut', 'DateFin'
            ]);
        });
    }
}; 