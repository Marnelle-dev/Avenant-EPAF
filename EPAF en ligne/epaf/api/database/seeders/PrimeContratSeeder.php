<?php

namespace Database\Seeders;

use App\Models\PrimeContrat;
use Illuminate\Database\Seeder;

class PrimeContratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PrimeContrat::factory()
            ->count(5)
            ->create();
    }
}
