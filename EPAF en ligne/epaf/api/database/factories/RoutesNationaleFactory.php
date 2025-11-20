<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\RoutesNationale;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoutesNationaleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = RoutesNationale::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'CodeRoute' => $this->faker->text(255),
            'Description' => $this->faker->sentence(15),
            'statut_id' => \App\Models\Statut::factory(),
        ];
    }
}
