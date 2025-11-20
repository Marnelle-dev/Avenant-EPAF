<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutContratsTest extends TestCase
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
    public function it_gets_statut_contrats()
    {
        $statut = Statut::factory()->create();
        $contrats = Contrat::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.contrats.index', $statut)
        );

        $response->assertOk()->assertSee($contrats[0]->NumContrat);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_contrats()
    {
        $statut = Statut::factory()->create();
        $data = Contrat::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.contrats.store', $statut),
            $data
        );

        $this->assertDatabaseHas('contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contrat = Contrat::latest('id')->first();

        $this->assertEquals($statut->id, $contrat->statut_id);
    }
}
