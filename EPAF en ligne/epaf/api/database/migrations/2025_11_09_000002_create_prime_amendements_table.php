<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prime_amendements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('amendement_id');
            $table->double('Montant', 15, 2);
            $table->double('Taux', 15, 8)->nullable();
            $table->double('PrimeNette', 15, 2)->nullable();
            $table->double('Accessoires', 15, 2)->nullable();
            $table->double('Taxe', 15, 2)->nullable();
            $table->double('PrimeTotale', 15, 2)->nullable();
            $table->timestamps();

            $table->foreign('amendement_id')
                ->references('id')
                ->on('amendements')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prime_amendements');
    }
};

