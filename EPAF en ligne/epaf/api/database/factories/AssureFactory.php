<?php

namespace Database\Factories;

use App\Models\Assure;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssureFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Assure::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'AssureNom' => $this->faker->text(255),
            'AssureRaisonSocial' => $this->faker->text(255),
            'AssureRCCM' => $this->faker->text(255),
            'AssureNIU' => $this->faker->text(255),
            'AssureActivite' => $this->faker->text(255),
            'AssureAdresse' => $this->faker->text(255),
            'AssureBP' => $this->faker->text(255),
            'AssureVille' => $this->faker->text(255),
            'AssurePays' => $this->faker->text(255),
            'type_assure_id' => \App\Models\TypeAssure::factory(),
            'departement_id' => \App\Models\Departement::factory(),
            'statut_id' => \App\Models\Statut::factory(),
        ];
    }
}
