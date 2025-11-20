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
        Schema::create('prime_contrats', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('Taux')->nullable();
            $table->double('Montant');
            $table->double('PrimeNette')->nullable();
            $table->double('Accessoires')->nullable();
            $table->double('Taxe')->nullable();
            $table->unsignedBigInteger('contrat_id')->default(0);
            $table->unsignedBigInteger('statut_id');
            $table->unsignedBigInteger('partenaire_id');
            $table->unsignedBigInteger('user_id');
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
        Schema::dropIfExists('prime_contrats');
    }
};
