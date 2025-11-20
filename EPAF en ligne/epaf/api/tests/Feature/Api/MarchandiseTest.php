<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Marchandise;

use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MarchandiseTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create(['email' => 'admin@admin.com']);

        Sanctum::actingAs($user, [], 'web');

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_gets_marchandises_list()
    {
        $marchandises = Marchandise::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.marchandises.index'));

        $response->assertOk()->assertSee($marchandises[0]->Designation);
    }

    /**
     * @test
     */
    public function it_stores_the_marchandise()
    {
        $data = Marchandise::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.marchandises.store'), $data);

        $this->assertDatabaseHas('marchandises', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_marchandise()
    {
        $marchandise = Marchandise::factory()->create();

        $contrat = Contrat::factory()->create();

        $data = [
            'Designation' => $this->faker->text(255),
            'Nature' => $this->faker->text(255),
            'Specifictes' => $this->faker->text(255),
            'Conditionnement' => $this->faker->text(255),
            'DescriptionConditionnement' => $this->faker->sentence(15),
            'Valeur' => $this->faker->randomNumber(2),
            'poids' => $this->faker->text(255),
            'NumeroBL' => $this->faker->text(255),
            'Marque' => $this->faker->text(255),
            'contrat_id' => $contrat->id,
        ];

        $response = $this->putJson(
            route('api.marchandises.update', $marchandise),
            $data
        );

        $data['id'] = $marchandise->id;

        $this->assertDatabaseHas('marchandises', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_marchandise()
    {
        $marchandise = Marchandise::factory()->create();

        $response = $this->deleteJson(
            route('api.marchandises.destroy', $marchandise)
        );

        $this->assertModelMissing($marchandise);

        $response->assertNoContent();
    }
}
