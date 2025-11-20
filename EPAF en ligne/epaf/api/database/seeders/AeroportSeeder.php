<?php

namespace Database\Seeders;

use App\Models\Aeroport;
use Illuminate\Database\Seeder;

class AeroportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Aeroport::factory()
            ->count(5)
            ->create();
    }
}
