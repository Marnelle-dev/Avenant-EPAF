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
        Schema::create('voyages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('TypeVoyage');
            $table->string('LieuSejour');
            $table->string('DureeSejour');
            $table->string('NomTransporteur');
            $table->string('NomNavire');
            $table->string('TypeNavire');
            $table->string('TypeTransport');
            $table->string('LieuChargement');
            $table->string('LieuDechargement');
            $table->unsignedBigInteger('module_id');
            $table->unsignedBigInteger('contrat_id');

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
        Schema::dropIfExists('voyages');
    }
};
