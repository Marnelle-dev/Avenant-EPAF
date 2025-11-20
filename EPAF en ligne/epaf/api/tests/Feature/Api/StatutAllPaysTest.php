<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Pays;
use App\Models\Statut;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutAllPaysTest extends TestCase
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
    public function it_gets_statut_all_pays()
    {
        $statut = Statut::factory()->create();
        $allPays = Pays::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.all-pays.index', $statut)
        );

        $response->assertOk()->assertSee($allPays[0]->NomPays);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_all_pays()
    {
        $statut = Statut::factory()->create();
        $data = Pays::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.all-pays.store', $statut),
            $data
        );

        $this->assertDatabaseHas('pays', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $pays = Pays::latest('id')->first();

        $this->assertEquals($statut->id, $pays->statut_id);
    }
}
