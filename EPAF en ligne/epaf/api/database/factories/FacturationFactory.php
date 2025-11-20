<?php

namespace Database\Factories;

use App\Models\Facturation;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacturationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Facturation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'NumFacturation' => $this->faker->text(255),
            'MontantTotalHT' => $this->faker->text(255),
            'EtatFacturation' => $this->faker->text(255),
            'contrat_id' => \App\Models\Contrat::factory(),
            'partenaire_id' => \App\Models\Partenaire::factory(),
        ];
    }
}
