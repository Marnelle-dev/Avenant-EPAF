<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Voyage;

use App\Models\Module;
use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class VoyageTest extends TestCase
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
    public function it_gets_voyages_list()
    {
        $voyages = Voyage::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.voyages.index'));

        $response->assertOk()->assertSee($voyages[0]->TypeVoyage);
    }

    /**
     * @test
     */
    public function it_stores_the_voyage()
    {
        $data = Voyage::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.voyages.store'), $data);

        $this->assertDatabaseHas('voyages', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_voyage()
    {
        $voyage = Voyage::factory()->create();

        $module = Module::factory()->create();
        $contrat = Contrat::factory()->create();

        $data = [
            'TypeVoyage' => $this->faker->text(255),
            'LieuSejour' => $this->faker->text(255),
            'DureeSejour' => $this->faker->text(255),
            'NomTransporteur' => $this->faker->text(255),
            'NomNavire' => $this->faker->text(255),
            'TypeNavire' => $this->faker->text(255),
            'TypeTransport' => $this->faker->text(255),
            'LieuChargement' => $this->faker->text(255),
            'LieuDechargement' => $this->faker->text(255),
            'module_id' => $module->id,
            'contrat_id' => $contrat->id,
        ];

        $response = $this->putJson(route('api.voyages.update', $voyage), $data);

        $data['id'] = $voyage->id;

        $this->assertDatabaseHas('voyages', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_voyage()
    {
        $voyage = Voyage::factory()->create();

        $response = $this->deleteJson(route('api.voyages.destroy', $voyage));

        $this->assertModelMissing($voyage);

        $response->assertNoContent();
    }
}
