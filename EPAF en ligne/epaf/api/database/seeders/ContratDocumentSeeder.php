<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContratDocument;

class ContratDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ContratDocument::factory()
            ->count(5)
            ->create();
    }
}
