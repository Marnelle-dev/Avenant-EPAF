<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Facturation;

use App\Models\Contrat;
use App\Models\Partenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FacturationTest extends TestCase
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
    public function it_gets_facturations_list()
    {
        $facturations = Facturation::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.facturations.index'));

        $response->assertOk()->assertSee($facturations[0]->NumFacturation);
    }

    /**
     * @test
     */
    public function it_stores_the_facturation()
    {
        $data = Facturation::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.facturations.store'), $data);

        $this->assertDatabaseHas('facturations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_facturation()
    {
        $facturation = Facturation::factory()->create();

        $contrat = Contrat::factory()->create();
        $partenaire = Partenaire::factory()->create();

        $data = [
            'NumFacturation' => $this->faker->text(255),
            'MontantTotalHT' => $this->faker->text(255),
            'EtatFacturation' => $this->faker->text(255),
            'contrat_id' => $contrat->id,
            'partenaire_id' => $partenaire->id,
        ];

        $response = $this->putJson(
            route('api.facturations.update', $facturation),
            $data
        );

        $data['id'] = $facturation->id;

        $this->assertDatabaseHas('facturations', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_facturation()
    {
        $facturation = Facturation::factory()->create();

        $response = $this->deleteJson(
            route('api.facturations.destroy', $facturation)
        );

        $this->assertModelMissing($facturation);

        $response->assertNoContent();
    }
}
