<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContratValidation;

class ContratValidationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ContratValidation::factory()
            ->count(5)
            ->create();
    }
}
