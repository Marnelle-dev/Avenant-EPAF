<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\PrimeContrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutPrimeContratsTest extends TestCase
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
    public function it_gets_statut_prime_contrats()
    {
        $statut = Statut::factory()->create();
        $primeContrats = PrimeContrat::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(
            route('api.statuts.prime-contrats.index', $statut)
        );

        $response->assertOk()->assertSee($primeContrats[0]->Taux);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_prime_contrats()
    {
        $statut = Statut::factory()->create();
        $data = PrimeContrat::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.prime-contrats.store', $statut),
            $data
        );

        $this->assertDatabaseHas('prime_contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $primeContrat = PrimeContrat::latest('id')->first();

        $this->assertEquals($statut->id, $primeContrat->statut_id);
    }
}
