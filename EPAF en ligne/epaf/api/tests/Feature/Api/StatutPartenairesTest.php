<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\Partenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutPartenairesTest extends TestCase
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
    public function it_gets_statut_partenaires()
    {
        $statut = Statut::factory()->create();
        $partenaires = Partenaire::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.partenaires.index', $statut)
        );

        $response->assertOk()->assertSee($partenaires[0]->CodePartenaire);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_partenaires()
    {
        $statut = Statut::factory()->create();
        $data = Partenaire::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.partenaires.store', $statut),
            $data
        );

        $this->assertDatabaseHas('partenaires', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $partenaire = Partenaire::latest('id')->first();

        $this->assertEquals($statut->id, $partenaire->statut_id);
    }
}
