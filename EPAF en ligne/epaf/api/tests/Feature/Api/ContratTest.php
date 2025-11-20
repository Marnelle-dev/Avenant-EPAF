<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;

use App\Models\Assure;
use App\Models\Statut;
use App\Models\Garantie;
use App\Models\Partenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratTest extends TestCase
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
    public function it_gets_contrats_list()
    {
        $contrats = Contrat::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.contrats.index'));

        $response->assertOk()->assertSee($contrats[0]->NumContrat);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat()
    {
        $data = Contrat::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.contrats.store'), $data);

        $this->assertDatabaseHas('contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_contrat()
    {
        $contrat = Contrat::factory()->create();

        $garantie = Garantie::factory()->create();
        $assure = Assure::factory()->create();
        $statut = Statut::factory()->create();
        $partenaire = Partenaire::factory()->create();

        $data = [
            'NumContrat' => $this->faker->text(255),
            'NoPolice' => $this->faker->text(255),
            'Duree' => $this->faker->text(255),
            'DateDebut' => $this->faker->date,
            'DateFin' => $this->faker->date,
            'TypeContrat' => $this->faker->text(255),
            'DateSouscription' => $this->faker->date,
            'DateSignature' => $this->faker->date,
            'ValeurAssurance' => $this->faker->text(255),
            'garantie_id' => $garantie->id,
            'assure_id' => $assure->id,
            'statut_id' => $statut->id,
            'partenaire_id' => $partenaire->id,
        ];

        $response = $this->putJson(
            route('api.contrats.update', $contrat),
            $data
        );

        $data['id'] = $contrat->id;

        $this->assertDatabaseHas('contrats', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_contrat()
    {
        $contrat = Contrat::factory()->create();

        $response = $this->deleteJson(route('api.contrats.destroy', $contrat));

        $this->assertModelMissing($contrat);

        $response->assertNoContent();
    }
}
