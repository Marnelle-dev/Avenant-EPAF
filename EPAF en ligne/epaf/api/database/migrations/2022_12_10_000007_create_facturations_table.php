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
        Schema::create('facturations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('NumFacturation');
            $table->string('MontantTotalHT');
            $table->string('EtatFacturation');
            $table->unsignedBigInteger('contrat_id');
            $table->unsignedBigInteger('partenaire_id');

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
        Schema::dropIfExists('facturations');
    }
};
