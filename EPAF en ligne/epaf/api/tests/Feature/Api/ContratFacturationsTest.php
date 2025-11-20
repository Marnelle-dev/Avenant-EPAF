<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\Facturation;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratFacturationsTest extends TestCase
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
    public function it_gets_contrat_facturations()
    {
        $contrat = Contrat::factory()->create();
        $facturations = Facturation::factory()
            ->count(2)
            ->create([
                'contrat_id' => $contrat->id,
            ]);

        $response = $this->getJson(
            route('api.contrats.facturations.index', $contrat)
        );

        $response->assertOk()->assertSee($facturations[0]->NumFacturation);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_facturations()
    {
        $contrat = Contrat::factory()->create();
        $data = Facturation::factory()
            ->make([
                'contrat_id' => $contrat->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.contrats.facturations.store', $contrat),
            $data
        );

        $this->assertDatabaseHas('facturations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $facturation = Facturation::latest('id')->first();

        $this->assertEquals($contrat->id, $facturation->contrat_id);
    }
}
