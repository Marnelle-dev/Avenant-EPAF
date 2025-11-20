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
        Schema::create('partenaires', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('CodePartenaire');
            $table->string('NomPartenaire');
            $table->string('Telephone');
            $table->string('Mobile');
            $table->string('Email');
            $table->integer('Etat');
            $table->string('LogoName');
            $table->string('LogoPath');
            $table->unsignedBigInteger('type_partenaire_id');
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
        Schema::dropIfExists('partenaires');
    }
};
