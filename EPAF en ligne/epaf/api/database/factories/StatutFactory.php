<?php

namespace Database\Factories;

use App\Models\Statut;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatutFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Statut::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nomstatut' => $this->faker->text(255),
            'statutentite' => $this->faker->text(255),
        ];
    }
}
