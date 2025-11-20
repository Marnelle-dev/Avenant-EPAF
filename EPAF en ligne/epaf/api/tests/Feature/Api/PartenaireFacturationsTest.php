<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Partenaire;
use App\Models\Facturation;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PartenaireFacturationsTest extends TestCase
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
    public function it_gets_partenaire_facturations()
    {
        $partenaire = Partenaire::factory()->create();
        $facturations = Facturation::factory()
            ->count(2)
            ->create([
                'partenaire_id' => $partenaire->id,
            ]);

        $response = $this->getJson(
            route('api.partenaires.facturations.index', $partenaire)
        );

        $response->assertOk()->assertSee($facturations[0]->NumFacturation);
    }

    /**
     * @test
     */
    public function it_stores_the_partenaire_facturations()
    {
        $partenaire = Partenaire::factory()->create();
        $data = Facturation::factory()
            ->make([
                'partenaire_id' => $partenaire->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.partenaires.facturations.store', $partenaire),
            $data
        );

        $this->assertDatabaseHas('facturations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $facturation = Facturation::latest('id')->first();

        $this->assertEquals($partenaire->id, $facturation->partenaire_id);
    }
}
