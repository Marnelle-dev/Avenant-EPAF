<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\PrimeContrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserPrimeContratsTest extends TestCase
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
    public function it_gets_user_prime_contrats()
    {
        $user = User::factory()->create();
        $primeContrats = PrimeContrat::factory()
            ->count(2)
            ->create([
                'user_id' => $user->id,
            ]);

        $response = $this->getJson(
            route('api.users.prime-contrats.index', $user)
        );

        $response->assertOk()->assertSee($primeContrats[0]->Taux);
    }

    /**
     * @test
     */
    public function it_stores_the_user_prime_contrats()
    {
        $user = User::factory()->create();
        $data = PrimeContrat::factory()
            ->make([
                'user_id' => $user->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.users.prime-contrats.store', $user),
            $data
        );

        $this->assertDatabaseHas('prime_contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $primeContrat = PrimeContrat::latest('id')->first();

        $this->assertEquals($user->id, $primeContrat->user_id);
    }
}
