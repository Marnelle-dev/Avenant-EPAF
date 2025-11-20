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
        Schema::create('assures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('AssureNom');
            $table->string('AssureRaisonSocial')->nullable();
            $table->string('AssureRCCM')->nullable();
            $table->string('AssureNIU');
            $table->string('AssureActivite')->nullable();
            $table->string('AssureAdresse');
            $table->string('AssureBP')->nullable();
            $table->string('AssureVille');
            $table->string('AssurePays');
            $table->unsignedBigInteger('type_assure_id');
            $table->unsignedBigInteger('departement_id');
            $table->unsignedBigInteger('statut_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assures');
    }
};
