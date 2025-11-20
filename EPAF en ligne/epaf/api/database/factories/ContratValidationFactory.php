<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\ContratValidation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContratValidationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ContratValidation::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'contrat_id' => \App\Models\Contrat::factory(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
