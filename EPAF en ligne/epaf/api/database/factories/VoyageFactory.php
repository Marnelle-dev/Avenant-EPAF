<?php

namespace Database\Factories;

use App\Models\Voyage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class VoyageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Voyage::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'TypeVoyage' => $this->faker->text(255),
            'LieuSejour' => $this->faker->text(255),
            'DureeSejour' => $this->faker->text(255),
            'NomTransporteur' => $this->faker->text(255),
            'NomNavire' => $this->faker->text(255),
            'TypeNavire' => $this->faker->text(255),
            'TypeTransport' => $this->faker->text(255),
            'LieuChargement' => $this->faker->text(255),
            'LieuDechargement' => $this->faker->text(255),
            'module_id' => \App\Models\Module::factory(),
            'contrat_id' => \App\Models\Contrat::factory(),
        ];
    }
}
