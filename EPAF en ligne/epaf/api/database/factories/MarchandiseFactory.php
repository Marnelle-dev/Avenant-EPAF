<?php

namespace Database\Factories;

use App\Models\Marchandise;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarchandiseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Marchandise::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'Designation' => $this->faker->text(255),
            'Nature' => $this->faker->text(255),
            'Specifictes' => $this->faker->text(255),
            'Conditionnement' => $this->faker->text(255),
            'DescriptionConditionnement' => $this->faker->sentence(15),
            'Valeur' => $this->faker->randomNumber(2),
            'poids' => $this->faker->text(255),
            'NumeroBL' => $this->faker->text(255),
            'Marque' => $this->faker->text(255),
            'contrat_id' => \App\Models\Contrat::factory(),
        ];
    }
}
