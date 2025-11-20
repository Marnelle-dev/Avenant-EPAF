<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Assure;
use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AssureContratsTest extends TestCase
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
    public function it_gets_assure_contrats()
    {
        $assure = Assure::factory()->create();
        $contrats = Contrat::factory()
            ->count(2)
            ->create([
                'assure_id' => $assure->id,
            ]);

        $response = $this->getJson(
            route('api.assures.contrats.index', $assure)
        );

        $response->assertOk()->assertSee($contrats[0]->NumContrat);
    }

    /**
     * @test
     */
    public function it_stores_the_assure_contrats()
    {
        $assure = Assure::factory()->create();
        $data = Contrat::factory()
            ->make([
                'assure_id' => $assure->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.assures.contrats.store', $assure),
            $data
        );

        $this->assertDatabaseHas('contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contrat = Contrat::latest('id')->first();

        $this->assertEquals($assure->id, $contrat->assure_id);
    }
}
