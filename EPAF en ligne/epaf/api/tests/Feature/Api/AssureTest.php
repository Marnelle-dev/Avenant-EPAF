<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Assure;

use App\Models\Statut;
use App\Models\TypeAssure;
use App\Models\Departement;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AssureTest extends TestCase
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
    public function it_gets_assures_list()
    {
        $assures = Assure::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.assures.index'));

        $response->assertOk()->assertSee($assures[0]->AssureNom);
    }

    /**
     * @test
     */
    public function it_stores_the_assure()
    {
        $data = Assure::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.assures.store'), $data);

        $this->assertDatabaseHas('assures', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_assure()
    {
        $assure = Assure::factory()->create();

        $typeAssure = TypeAssure::factory()->create();
        $departement = Departement::factory()->create();
        $statut = Statut::factory()->create();

        $data = [
            'AssureNom' => $this->faker->text(255),
            'AssureRaisonSocial' => $this->faker->text(255),
            'AssureRCCM' => $this->faker->text(255),
            'AssureNIU' => $this->faker->text(255),
            'AssureActivite' => $this->faker->text(255),
            'AssureAdresse' => $this->faker->text(255),
            'AssureBP' => $this->faker->text(255),
            'AssureVille' => $this->faker->text(255),
            'AssurePays' => $this->faker->text(255),
            'type_assure_id' => $typeAssure->id,
            'departement_id' => $departement->id,
            'statut_id' => $statut->id,
        ];

        $response = $this->putJson(route('api.assures.update', $assure), $data);

        $data['id'] = $assure->id;

        $this->assertDatabaseHas('assures', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_assure()
    {
        $assure = Assure::factory()->create();

        $response = $this->deleteJson(route('api.assures.destroy', $assure));

        $this->assertModelMissing($assure);

        $response->assertNoContent();
    }
}
