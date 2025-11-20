<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\PrimeContrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratPrimeContratsTest extends TestCase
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
    public function it_gets_contrat_prime_contrats()
    {
        $contrat = Contrat::factory()->create();
        $primeContrats = PrimeContrat::factory()
            ->count(2)
            ->create([
                'contrat_id' => $contrat->id,
            ]);

        $response = $this->getJson(
            route('api.contrats.prime-contrats.index', $contrat)
        );

        $response->assertOk()->assertSee($primeContrats[0]->Taux);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_prime_contrats()
    {
        $contrat = Contrat::factory()->create();
        $data = PrimeContrat::factory()
            ->make([
                'contrat_id' => $contrat->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.contrats.prime-contrats.store', $contrat),
            $data
        );

        $this->assertDatabaseHas('prime_contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $primeContrat = PrimeContrat::latest('id')->first();

        $this->assertEquals($contrat->id, $primeContrat->contrat_id);
    }
}
