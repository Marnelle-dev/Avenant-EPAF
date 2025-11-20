<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Partenaire;
use App\Models\TypePartenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TypePartenairePartenairesTest extends TestCase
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
    public function it_gets_type_partenaire_partenaires()
    {
        $typePartenaire = TypePartenaire::factory()->create();
        $partenaires = Partenaire::factory()
            ->count(2)
            ->create([
                'type_partenaire_id' => $typePartenaire->id,
            ]);

        $response = $this->getJson(
            route('api.type-partenaires.partenaires.index', $typePartenaire)
        );

        $response->assertOk()->assertSee($partenaires[0]->CodePartenaire);
    }

    /**
     * @test
     */
    public function it_stores_the_type_partenaire_partenaires()
    {
        $typePartenaire = TypePartenaire::factory()->create();
        $data = Partenaire::factory()
            ->make([
                'type_partenaire_id' => $typePartenaire->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.type-partenaires.partenaires.store', $typePartenaire),
            $data
        );

        $this->assertDatabaseHas('partenaires', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $partenaire = Partenaire::latest('id')->first();

        $this->assertEquals(
            $typePartenaire->id,
            $partenaire->type_partenaire_id
        );
    }
}
