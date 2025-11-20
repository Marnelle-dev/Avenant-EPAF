<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Insérer le statut "Annulé" pour les contrats (ID 23)
        DB::table('statuts')->insert([
            'id' => 23,
            'nomstatut' => 'Annulé',
            'statutentite' => 'contrats',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Supprimer le statut "Annulé"
        DB::table('statuts')->where('id', 23)->delete();
    }
};
