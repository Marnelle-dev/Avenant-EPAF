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
        Schema::table('prime_contrats', function (Blueprint $table) {
            $table
                ->foreign('contrat_id')
                ->references('id')
                ->on('contrats')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('statut_id')
                ->references('id')
                ->on('statuts')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('partenaire_id')
                ->references('id')
                ->on('partenaires')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('user_id')
                ->references('id')
                ->on('users')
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
        Schema::table('prime_contrats', function (Blueprint $table) {
            $table->dropForeign(['contrat_id']);
            $table->dropForeign(['statut_id']);
            $table->dropForeign(['partenaire_id']);
            $table->dropForeign(['user_id']);
        });
    }
};
