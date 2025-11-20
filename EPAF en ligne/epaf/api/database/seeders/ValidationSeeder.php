<?php

namespace Database\Seeders;

use App\Models\Validation;
use Illuminate\Database\Seeder;

class ValidationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Validation::factory()
            ->count(5)
            ->create();
    }
}
