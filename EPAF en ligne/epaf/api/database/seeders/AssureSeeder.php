<?php

namespace Database\Seeders;

use App\Models\Assure;
use Illuminate\Database\Seeder;

class AssureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Assure::factory()
            ->count(5)
            ->create();
    }
}
