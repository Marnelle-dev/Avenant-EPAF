<?php

namespace Database\Seeders;

use App\Models\TypeAssure;
use Illuminate\Database\Seeder;

class TypeAssureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TypeAssure::factory()
            ->count(5)
            ->create();
    }
}
