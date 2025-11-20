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
            // Index pour les recherches fréquentes
            $table->index('NoPolice', 'idx_amendements_nopolice');
            $table->index('statut_id', 'idx_amendements_statut');
            $table->index('user_id', 'idx_amendements_user');
            $table->index('partenaire_id', 'idx_amendements_partenaire');
            
            // Index composé pour les requêtes avec statut
            $table->index(['NoPolice', 'statut_id'], 'idx_amendements_police_statut');
            $table->index(['user_id', 'statut_id'], 'idx_amendements_user_statut');
            
            // Index pour la recherche par date
            $table->index('created_at', 'idx_amendements_created');
        });
        
        Schema::table('contrats', function (Blueprint $table) {
            // Index pour les jointures avec amendements
            if (!Schema::hasIndex('contrats', 'idx_contrats_nopolice')) {
                $table->index('NoPolice', 'idx_contrats_nopolice');
            }
            if (!Schema::hasIndex('contrats', 'idx_contrats_assure')) {
                $table->index('assure_id', 'idx_contrats_assure');
            }
            if (!Schema::hasIndex('contrats', 'idx_contrats_partenaire')) {
                $table->index('partenaire_id', 'idx_contrats_partenaire');
            }
            if (!Schema::hasIndex('contrats', 'idx_contrats_statut')) {
                $table->index('statut_id', 'idx_contrats_statut');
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
            $table->dropIndex('idx_amendements_nopolice');
            $table->dropIndex('idx_amendements_statut');
            $table->dropIndex('idx_amendements_user');
            $table->dropIndex('idx_amendements_partenaire');
            $table->dropIndex('idx_amendements_police_statut');
            $table->dropIndex('idx_amendements_user_statut');
            $table->dropIndex('idx_amendements_created');
        });
        
        Schema::table('contrats', function (Blueprint $table) {
            if (Schema::hasIndex('contrats', 'idx_contrats_nopolice')) {
                $table->dropIndex('idx_contrats_nopolice');
            }
            if (Schema::hasIndex('contrats', 'idx_contrats_assure')) {
                $table->dropIndex('idx_contrats_assure');
            }
            if (Schema::hasIndex('contrats', 'idx_contrats_partenaire')) {
                $table->dropIndex('idx_contrats_partenaire');
            }
            if (Schema::hasIndex('contrats', 'idx_contrats_statut')) {
                $table->dropIndex('idx_contrats_statut');
            }
        });
    }
};
