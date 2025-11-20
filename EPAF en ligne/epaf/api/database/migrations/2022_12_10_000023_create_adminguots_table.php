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
        Schema::create('adminguots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('username');
            $table->string('nomprenom');
            $table->string('email');
            $table->string('mobile');
            $table->string('password');
            $table->string('etat');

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
        Schema::dropIfExists('adminguots');
    }
};
