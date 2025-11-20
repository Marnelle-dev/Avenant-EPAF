<?php

namespace Database\Factories;

use App\Models\Contrat;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContratFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Contrat::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'NumContrat' => $this->faker->text(255),
            'NoPolice' => $this->faker->text(255),
            'Duree' => $this->faker->text(255),
            'DateDebut' => $this->faker->date,
            'DateFin' => $this->faker->date,
            'TypeContrat' => $this->faker->text(255),
            'DateSouscription' => $this->faker->date,
            'DateSignature' => $this->faker->date,
            'ValeurAssurance' => $this->faker->text(255),
            'garantie_id' => \App\Models\Garantie::factory(),
            'assure_id' => \App\Models\Assure::factory(),
            'statut_id' => \App\Models\Statut::factory(),
            'partenaire_id' => \App\Models\Partenaire::factory(),
        ];
    }
}
