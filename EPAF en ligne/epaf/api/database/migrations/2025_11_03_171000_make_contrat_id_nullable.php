<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Rendre contrat_id et assureur_id nullable via SQL brut
        DB::statement('ALTER TABLE amendements MODIFY contrat_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE amendements MODIFY assureur_id BIGINT UNSIGNED NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE amendements MODIFY contrat_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE amendements MODIFY assureur_id BIGINT UNSIGNED NOT NULL');
    }
};

