<?php

namespace Database\Seeders;

use App\Models\Facturation;
use Illuminate\Database\Seeder;

class FacturationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Facturation::factory()
            ->count(5)
            ->create();
    }
}
