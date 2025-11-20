<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\TypePartenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutTypePartenairesTest extends TestCase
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
    public function it_gets_statut_type_partenaires()
    {
        $statut = Statut::factory()->create();
        $typePartenaires = TypePartenaire::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.type-partenaires.index', $statut)
        );

        $response->assertOk()->assertSee($typePartenaires[0]->Description);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_type_partenaires()
    {
        $statut = Statut::factory()->create();
        $data = TypePartenaire::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.type-partenaires.store', $statut),
            $data
        );

        $this->assertDatabaseHas('type_partenaires', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $typePartenaire = TypePartenaire::latest('id')->first();

        $this->assertEquals($statut->id, $typePartenaire->statut_id);
    }
}
