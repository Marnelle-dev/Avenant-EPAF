<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\PrimeContrat;

use App\Models\Statut;
use App\Models\Contrat;
use App\Models\Partenaire;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PrimeContratTest extends TestCase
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
    public function it_gets_prime_contrats_list()
    {
        $primeContrats = PrimeContrat::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.prime-contrats.index'));

        $response->assertOk()->assertSee($primeContrats[0]->Taux);
    }

    /**
     * @test
     */
    public function it_stores_the_prime_contrat()
    {
        $data = PrimeContrat::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.prime-contrats.store'), $data);

        $this->assertDatabaseHas('prime_contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_prime_contrat()
    {
        $primeContrat = PrimeContrat::factory()->create();

        $contrat = Contrat::factory()->create();
        $statut = Statut::factory()->create();
        $partenaire = Partenaire::factory()->create();
        $user = User::factory()->create();

        $data = [
            'Taux' => $this->faker->text(255),
            'Montant' => $this->faker->randomNumber(2),
            'PrimeNette' => $this->faker->randomNumber(2),
            'Accessoires' => $this->faker->randomNumber(2),
            'Taxe' => $this->faker->randomNumber(2),
            'contrat_id' => $contrat->id,
            'statut_id' => $statut->id,
            'partenaire_id' => $partenaire->id,
            'user_id' => $user->id,
        ];

        $response = $this->putJson(
            route('api.prime-contrats.update', $primeContrat),
            $data
        );

        $data['id'] = $primeContrat->id;

        $this->assertDatabaseHas('prime_contrats', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_prime_contrat()
    {
        $primeContrat = PrimeContrat::factory()->create();

        $response = $this->deleteJson(
            route('api.prime-contrats.destroy', $primeContrat)
        );

        $this->assertModelMissing($primeContrat);

        $response->assertNoContent();
    }
}
