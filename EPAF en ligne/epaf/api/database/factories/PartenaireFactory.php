<?php

namespace Database\Factories;

use App\Models\Partenaire;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartenaireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Partenaire::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'CodePartenaire' => $this->faker->text(255),
            'NomPartenaire' => $this->faker->text(255),
            'Telephone' => $this->faker->text(255),
            'Mobile' => $this->faker->phoneNumber,
            'Email' => $this->faker->email,
            'Etat' => $this->faker->randomNumber(0),
            'LogoName' => $this->faker->text(255),
            'LogoPath' => $this->faker->text(255),
            'type_partenaire_id' => \App\Models\TypePartenaire::factory(),
            'statut_id' => \App\Models\Statut::factory(),
        ];
    }
}
