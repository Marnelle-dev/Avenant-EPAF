<?php

namespace Database\Factories;

use App\Models\Garantie;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class GarantieFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Garantie::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'RisqueOrdinaires' => $this->faker->text(255),
            'AutresRisques' => $this->faker->text(255),
            'RisquesDeGuerres' => $this->faker->text(255),
        ];
    }
}
