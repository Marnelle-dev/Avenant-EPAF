<?php

namespace Database\Factories;

use App\Models\Adminguot;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdminguotFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Adminguot::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'username' => $this->faker->text(255),
            'nomprenom' => $this->faker->text(255),
            'email' => $this->faker->email,
            'mobile' => $this->faker->phoneNumber,
            'password' => $this->faker->password,
            'etat' => $this->faker->text(255),
        ];
    }
}
