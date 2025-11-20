<?php

namespace Database\Factories;

use App\Models\Massage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class MassageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Massage::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [];
    }
}
