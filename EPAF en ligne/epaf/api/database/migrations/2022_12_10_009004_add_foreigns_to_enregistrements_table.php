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
        Schema::table('enregistrements', function (Blueprint $table) {
            $table
                ->foreign('assure_id')
                ->references('id')
                ->on('assures')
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
        Schema::table('enregistrements', function (Blueprint $table) {
            $table->dropForeign(['assure_id']);
        });
    }
};
