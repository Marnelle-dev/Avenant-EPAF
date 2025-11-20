<?php

namespace Database\Factories;

use App\Models\Aeroport;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class AeroportFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Aeroport::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'CodeAeroport' => $this->faker->text(255),
            'Pays' => $this->faker->text(255),
            'statut_id' => \App\Models\Statut::factory(),
        ];
    }
}
