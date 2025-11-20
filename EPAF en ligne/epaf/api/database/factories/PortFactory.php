<?php

namespace Database\Factories;

use App\Models\Port;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Port::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'CodePort' => $this->faker->text(255),
            'Pays' => $this->faker->text(255),
            'Etat' => $this->faker->text(255),
        ];
    }
}
