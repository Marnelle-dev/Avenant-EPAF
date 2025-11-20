<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Adding an admin user
        $user = \App\Models\User::factory()
            ->count(1)
            ->create([
                'email' => 'admin@admin.com',
                'password' => \Hash::make('admin'),
            ]);
        $this->call(PermissionsSeeder::class);

        $this->call(AdminguotSeeder::class);
        $this->call(AeroportSeeder::class);
        $this->call(AssureSeeder::class);
        $this->call(ContratSeeder::class);
        $this->call(ContratDocumentSeeder::class);
        $this->call(ContratValidationSeeder::class);
        $this->call(DepartementSeeder::class);
        $this->call(EmailSeeder::class);
        $this->call(EnregistrementSeeder::class);
        $this->call(FacturationSeeder::class);
        $this->call(GarantieSeeder::class);
        $this->call(MarchandiseSeeder::class);
        $this->call(MassageSeeder::class);
        $this->call(ModuleSeeder::class);
        $this->call(PartenaireSeeder::class);
        $this->call(PaysSeeder::class);
        $this->call(PortSeeder::class);
        $this->call(PosteSeeder::class);
        $this->call(PrimeContratSeeder::class);
        $this->call(RoutesNationaleSeeder::class);
        $this->call(StatutSeeder::class);
        $this->call(TypeAssureSeeder::class);
        $this->call(TypePartenaireSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ValidationSeeder::class);
        $this->call(VoyageSeeder::class);
    }
}
