<?php

namespace Database\Seeders;

use App\Models\Massage;
use Illuminate\Database\Seeder;

class MassageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Massage::factory()
            ->count(5)
            ->create();
    }
}
