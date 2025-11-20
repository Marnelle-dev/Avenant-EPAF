<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\RoutesNationale;

use App\Models\Statut;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoutesNationaleTest extends TestCase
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
    public function it_gets_routes_nationales_list()
    {
        $routesNationales = RoutesNationale::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.routes-nationales.index'));

        $response->assertOk()->assertSee($routesNationales[0]->CodeRoute);
    }

    /**
     * @test
     */
    public function it_stores_the_routes_nationale()
    {
        $data = RoutesNationale::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(
            route('api.routes-nationales.store'),
            $data
        );

        $this->assertDatabaseHas('routes_nationales', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_routes_nationale()
    {
        $routesNationale = RoutesNationale::factory()->create();

        $statut = Statut::factory()->create();

        $data = [
            'CodeRoute' => $this->faker->text(255),
            'Description' => $this->faker->sentence(15),
            'statut_id' => $statut->id,
        ];

        $response = $this->putJson(
            route('api.routes-nationales.update', $routesNationale),
            $data
        );

        $data['id'] = $routesNationale->id;

        $this->assertDatabaseHas('routes_nationales', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_routes_nationale()
    {
        $routesNationale = RoutesNationale::factory()->create();

        $response = $this->deleteJson(
            route('api.routes-nationales.destroy', $routesNationale)
        );

        $this->assertModelMissing($routesNationale);

        $response->assertNoContent();
    }
}
