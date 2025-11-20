<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\Partenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PartenaireContratsTest extends TestCase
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
    public function it_gets_partenaire_contrats()
    {
        $partenaire = Partenaire::factory()->create();
        $contrats = Contrat::factory()
            ->count(2)
            ->create([
                'partenaire_id' => $partenaire->id,
            ]);

        $response = $this->getJson(
            route('api.partenaires.contrats.index', $partenaire)
        );

        $response->assertOk()->assertSee($contrats[0]->NumContrat);
    }

    /**
     * @test
     */
    public function it_stores_the_partenaire_contrats()
    {
        $partenaire = Partenaire::factory()->create();
        $data = Contrat::factory()
            ->make([
                'partenaire_id' => $partenaire->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.partenaires.contrats.store', $partenaire),
            $data
        );

        $this->assertDatabaseHas('contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contrat = Contrat::latest('id')->first();

        $this->assertEquals($partenaire->id, $contrat->partenaire_id);
    }
}
