<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\Garantie;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GarantieContratsTest extends TestCase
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
    public function it_gets_garantie_contrats()
    {
        $garantie = Garantie::factory()->create();
        $contrats = Contrat::factory()
            ->count(2)
            ->create([
                'garantie_id' => $garantie->id,
            ]);

        $response = $this->getJson(
            route('api.garanties.contrats.index', $garantie)
        );

        $response->assertOk()->assertSee($contrats[0]->NumContrat);
    }

    /**
     * @test
     */
    public function it_stores_the_garantie_contrats()
    {
        $garantie = Garantie::factory()->create();
        $data = Contrat::factory()
            ->make([
                'garantie_id' => $garantie->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.garanties.contrats.store', $garantie),
            $data
        );

        $this->assertDatabaseHas('contrats', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contrat = Contrat::latest('id')->first();

        $this->assertEquals($garantie->id, $contrat->garantie_id);
    }
}
