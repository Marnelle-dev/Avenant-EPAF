<?php

namespace Database\Factories;

use App\Models\Validation;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ValidationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Validation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'enregistrement_id' => \App\Models\Enregistrement::factory(),
        ];
    }
}
