<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\ContratDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContratDocumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ContratDocument::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'NomDocument' => $this->faker->text(255),
            'DocumentPath' => $this->faker->text(255),
            'contrat_id' => \App\Models\Contrat::factory(),
        ];
    }
}
