<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\RoutesNationale;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutRoutesNationalesTest extends TestCase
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
    public function it_gets_statut_routes_nationales()
    {
        $statut = Statut::factory()->create();
        $routesNationales = RoutesNationale::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.routes-nationales.index', $statut)
        );

        $response->assertOk()->assertSee($routesNationales[0]->CodeRoute);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_routes_nationales()
    {
        $statut = Statut::factory()->create();
        $data = RoutesNationale::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.routes-nationales.store', $statut),
            $data
        );

        $this->assertDatabaseHas('routes_nationales', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $routesNationale = RoutesNationale::latest('id')->first();

        $this->assertEquals($statut->id, $routesNationale->statut_id);
    }
}
