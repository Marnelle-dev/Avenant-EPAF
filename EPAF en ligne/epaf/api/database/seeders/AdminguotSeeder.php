<?php

namespace Database\Seeders;

use App\Models\Adminguot;
use Illuminate\Database\Seeder;

class AdminguotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Adminguot::factory()
            ->count(5)
            ->create();
    }
}
