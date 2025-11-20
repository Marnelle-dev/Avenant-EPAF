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
        Schema::table('voyages', function (Blueprint $table) {
            $table
                ->foreign('module_id')
                ->references('id')
                ->on('modules')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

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
        Schema::table('voyages', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropForeign(['contrat_id']);
        });
    }
};
