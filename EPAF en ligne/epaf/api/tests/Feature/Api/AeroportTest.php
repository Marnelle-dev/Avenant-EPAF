<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Aeroport;

use App\Models\Statut;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AeroportTest extends TestCase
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
    public function it_gets_aeroports_list()
    {
        $aeroports = Aeroport::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.aeroports.index'));

        $response->assertOk()->assertSee($aeroports[0]->CodeAeroport);
    }

    /**
     * @test
     */
    public function it_stores_the_aeroport()
    {
        $data = Aeroport::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.aeroports.store'), $data);

        $this->assertDatabaseHas('aeroports', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_aeroport()
    {
        $aeroport = Aeroport::factory()->create();

        $statut = Statut::factory()->create();

        $data = [
            'CodeAeroport' => $this->faker->text(255),
            'Pays' => $this->faker->text(255),
            'statut_id' => $statut->id,
        ];

        $response = $this->putJson(
            route('api.aeroports.update', $aeroport),
            $data
        );

        $data['id'] = $aeroport->id;

        $this->assertDatabaseHas('aeroports', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_aeroport()
    {
        $aeroport = Aeroport::factory()->create();

        $response = $this->deleteJson(
            route('api.aeroports.destroy', $aeroport)
        );

        $this->assertModelMissing($aeroport);

        $response->assertNoContent();
    }
}
