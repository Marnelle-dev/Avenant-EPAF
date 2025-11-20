<?php

namespace Database\Seeders;

use App\Models\Enregistrement;
use Illuminate\Database\Seeder;

class EnregistrementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Enregistrement::factory()
            ->count(5)
            ->create();
    }
}
