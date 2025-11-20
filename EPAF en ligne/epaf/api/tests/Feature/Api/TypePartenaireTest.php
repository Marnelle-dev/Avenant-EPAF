<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\TypePartenaire;

use App\Models\Statut;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TypePartenaireTest extends TestCase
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
    public function it_gets_type_partenaires_list()
    {
        $typePartenaires = TypePartenaire::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.type-partenaires.index'));

        $response->assertOk()->assertSee($typePartenaires[0]->Description);
    }

    /**
     * @test
     */
    public function it_stores_the_type_partenaire()
    {
        $data = TypePartenaire::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.type-partenaires.store'), $data);

        $this->assertDatabaseHas('type_partenaires', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_type_partenaire()
    {
        $typePartenaire = TypePartenaire::factory()->create();

        $statut = Statut::factory()->create();

        $data = [
            'Description' => $this->faker->sentence(15),
            'statut_id' => $statut->id,
        ];

        $response = $this->putJson(
            route('api.type-partenaires.update', $typePartenaire),
            $data
        );

        $data['id'] = $typePartenaire->id;

        $this->assertDatabaseHas('type_partenaires', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_type_partenaire()
    {
        $typePartenaire = TypePartenaire::factory()->create();

        $response = $this->deleteJson(
            route('api.type-partenaires.destroy', $typePartenaire)
        );

        $this->assertModelMissing($typePartenaire);

        $response->assertNoContent();
    }
}
