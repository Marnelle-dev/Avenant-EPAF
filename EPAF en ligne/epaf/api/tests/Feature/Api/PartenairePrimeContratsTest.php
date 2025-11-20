<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Partenaire;
use App\Models\PrimeContrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PartenairePrimeContratsTest extends TestCase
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
    public function it_gets_partenaire_prime_contrats()
    {
        $partenaire = Partenaire::factory()->create();
        $primeContrats = PrimeContrat::factory()
            ->count(2)
            ->create([
                'partenaire_id' => $partenaire->id,
            ]);

        $response = $this->getJson(
            route('api.partenaires.prime-contrats.index', $partenaire)
        );

        $response->assertOk()->assertSee($primeContrats[0]->Taux);
    }

    /**
     * @test
     */
    public function it_stores_the_partenaire_prime_contrats()
    {
        $partenaire = Partenaire::factory()->create();
        $data = PrimeContrat::factory()
            ->make([
                'partenaire_id' => $partenaire->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.partenaires.prime-contrats.store', $partenaire),
            $data
        );

        $this->assertDatabaseHas('prime_contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $primeContrat = PrimeContrat::latest('id')->first();

        $this->assertEquals($partenaire->id, $primeContrat->partenaire_id);
    }
}
