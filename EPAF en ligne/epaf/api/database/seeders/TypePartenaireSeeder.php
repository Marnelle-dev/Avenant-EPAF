<?php

namespace Database\Seeders;

use App\Models\TypePartenaire;
use Illuminate\Database\Seeder;

class TypePartenaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TypePartenaire::factory()
            ->count(5)
            ->create();
    }
}
