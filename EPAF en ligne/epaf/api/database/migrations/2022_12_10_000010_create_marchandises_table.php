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
        Schema::create('marchandises', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('Designation');
            $table->string('Nature');
            $table->string('Specifictes');
            $table->string('Conditionnement');
            $table->text('DescriptionConditionnement');
            $table->unsignedBigInteger('contrat_id');
            $table->double('Valeur');
            $table->string('poids');
            $table->string('NumeroBL');
            $table->string('Marque');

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
        Schema::dropIfExists('marchandises');
    }
};
