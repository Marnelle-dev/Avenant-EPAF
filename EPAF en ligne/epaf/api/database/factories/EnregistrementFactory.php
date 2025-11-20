<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\Enregistrement;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnregistrementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Enregistrement::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'assure_id' => \App\Models\Assure::factory(),
        ];
    }
}
