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
        Schema::table('contrat_documents', function (Blueprint $table) {
            $table
                ->foreign('contrat_id')
                ->references('id')
                ->on('contrats')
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
        Schema::table('contrat_documents', function (Blueprint $table) {
            $table->dropForeign(['contrat_id']);
        });
    }
};
