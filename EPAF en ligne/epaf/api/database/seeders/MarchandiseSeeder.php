<?php

namespace Database\Seeders;

use App\Models\Marchandise;
use Illuminate\Database\Seeder;

class MarchandiseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Marchandise::factory()
            ->count(5)
            ->create();
    }
}
