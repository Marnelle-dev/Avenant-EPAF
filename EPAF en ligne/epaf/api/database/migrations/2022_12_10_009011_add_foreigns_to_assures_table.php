<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assures', function (Blueprint $table) {
            $table
                ->foreign('type_assure_id')
                ->references('id')
                ->on('type_assures')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('departement_id')
                ->references('id')
                ->on('departements')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('statut_id')
                ->references('id')
                ->on('statuts')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assures', function (Blueprint $table) {
            $table->dropForeign(['type_assure_id']);
            $table->dropForeign(['departement_id']);
            $table->dropForeign(['statut_id']);
        });
    }
};
