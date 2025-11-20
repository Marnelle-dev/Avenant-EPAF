<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\Aeroport;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutAeroportsTest extends TestCase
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
    public function it_gets_statut_aeroports()
    {
        $statut = Statut::factory()->create();
        $aeroports = Aeroport::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.aeroports.index', $statut)
        );

        $response->assertOk()->assertSee($aeroports[0]->CodeAeroport);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_aeroports()
    {
        $statut = Statut::factory()->create();
        $data = Aeroport::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.aeroports.store', $statut),
            $data
        );

        $this->assertDatabaseHas('aeroports', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $aeroport = Aeroport::latest('id')->first();

        $this->assertEquals($statut->id, $aeroport->statut_id);
    }
}
