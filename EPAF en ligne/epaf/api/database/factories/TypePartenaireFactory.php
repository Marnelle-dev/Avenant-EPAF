<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\TypePartenaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class TypePartenaireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TypePartenaire::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'Description' => $this->faker->sentence(15),
            'statut_id' => \App\Models\Statut::factory(),
        ];
    }
}
