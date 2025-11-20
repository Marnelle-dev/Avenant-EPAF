<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoutesNationale;

class RoutesNationaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RoutesNationale::factory()
            ->count(5)
            ->create();
    }
}
