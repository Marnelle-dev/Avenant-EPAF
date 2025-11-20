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
        Schema::create('contrats', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('NumContrat');
            $table->string('NoPolice');
            $table->string('Duree');
            $table->date('DateDebut');
            $table->date('DateFin');
            $table->string('TypeContrat');
            $table->date('DateSouscription');
            $table->date('DateSignature');
            $table->string('NomAssure');
            $table->unsignedBigInteger('assure_id');
            $table->string('ValeurAssurance');
            $table->unsignedBigInteger('statut_id');
            $table->unsignedBigInteger('partenaire_id');
            $table->unsignedBigInteger('garantie_id');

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
        Schema::dropIfExists('contrats');
    }
};
