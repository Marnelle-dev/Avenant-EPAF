<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\Assure;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutAssuresTest extends TestCase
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
    public function it_gets_statut_assures()
    {
        $statut = Statut::factory()->create();
        $assures = Assure::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(route('api.statuts.assures.index', $statut));

        $response->assertOk()->assertSee($assures[0]->AssureNom);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_assures()
    {
        $statut = Statut::factory()->create();
        $data = Assure::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.assures.store', $statut),
            $data
        );

        $this->assertDatabaseHas('assures', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $assure = Assure::latest('id')->first();

        $this->assertEquals($statut->id, $assure->statut_id);
    }
}
