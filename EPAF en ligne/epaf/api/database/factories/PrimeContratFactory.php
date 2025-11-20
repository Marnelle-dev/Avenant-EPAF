<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\PrimeContrat;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrimeContratFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PrimeContrat::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'Taux' => $this->faker->text(255),
            'Montant' => $this->faker->randomNumber(2),
            'PrimeNette' => $this->faker->randomNumber(2),
            'Accessoires' => $this->faker->randomNumber(2),
            'Taxe' => $this->faker->randomNumber(2),
            'contrat_id' => \App\Models\Contrat::factory(),
            'statut_id' => \App\Models\Statut::factory(),
            'partenaire_id' => \App\Models\Partenaire::factory(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
