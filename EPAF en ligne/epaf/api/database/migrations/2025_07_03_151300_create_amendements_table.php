<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('amendements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contrat_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('assureur_id');
            $table->unsignedBigInteger('statut_id');
            $table->text('motif');
            $table->longText('data_avant');
            $table->longText('data_apres');
            $table->string('pdf_path')->nullable();
            $table->text('rejet_raison')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('contrat_id')->references('id')->on('contrats')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('assureur_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('statut_id')->references('id')->on('statuts')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('amendements');
    }
};
