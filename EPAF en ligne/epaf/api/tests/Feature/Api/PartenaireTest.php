<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Partenaire;

use App\Models\Statut;
use App\Models\TypePartenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PartenaireTest extends TestCase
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
    public function it_gets_partenaires_list()
    {
        $partenaires = Partenaire::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.partenaires.index'));

        $response->assertOk()->assertSee($partenaires[0]->CodePartenaire);
    }

    /**
     * @test
     */
    public function it_stores_the_partenaire()
    {
        $data = Partenaire::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.partenaires.store'), $data);

        $this->assertDatabaseHas('partenaires', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_partenaire()
    {
        $partenaire = Partenaire::factory()->create();

        $typePartenaire = TypePartenaire::factory()->create();
        $statut = Statut::factory()->create();

        $data = [
            'CodePartenaire' => $this->faker->text(255),
            'NomPartenaire' => $this->faker->text(255),
            'Telephone' => $this->faker->text(255),
            'Mobile' => $this->faker->phoneNumber,
            'Email' => $this->faker->email,
            'Etat' => $this->faker->randomNumber(0),
            'LogoName' => $this->faker->text(255),
            'LogoPath' => $this->faker->text(255),
            'type_partenaire_id' => $typePartenaire->id,
            'statut_id' => $statut->id,
        ];

        $response = $this->putJson(
            route('api.partenaires.update', $partenaire),
            $data
        );

        $data['id'] = $partenaire->id;

        $this->assertDatabaseHas('partenaires', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_partenaire()
    {
        $partenaire = Partenaire::factory()->create();

        $response = $this->deleteJson(
            route('api.partenaires.destroy', $partenaire)
        );

        $this->assertModelMissing($partenaire);

        $response->assertNoContent();
    }
}
