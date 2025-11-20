<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Assure;
use App\Models\Departement;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DepartementAssuresTest extends TestCase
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
    public function it_gets_departement_assures()
    {
        $departement = Departement::factory()->create();
        $assures = Assure::factory()
            ->count(2)
            ->create([
                'departement_id' => $departement->id,
            ]);

        $response = $this->getJson(
            route('api.departements.assures.index', $departement)
        );

        $response->assertOk()->assertSee($assures[0]->AssureNom);
    }

    /**
     * @test
     */
    public function it_stores_the_departement_assures()
    {
        $departement = Departement::factory()->create();
        $data = Assure::factory()
            ->make([
                'departement_id' => $departement->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.departements.assures.store', $departement),
            $data
        );

        $this->assertDatabaseHas('assures', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $assure = Assure::latest('id')->first();

        $this->assertEquals($departement->id, $assure->departement_id);
    }
}
