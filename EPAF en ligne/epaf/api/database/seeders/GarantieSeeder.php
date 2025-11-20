<?php

namespace Database\Seeders;

use App\Models\Garantie;
use Illuminate\Database\Seeder;

class GarantieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Garantie::factory()
            ->count(5)
            ->create();
    }
}
