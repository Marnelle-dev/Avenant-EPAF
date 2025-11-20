<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\Marchandise;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratMarchandisesTest extends TestCase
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
    public function it_gets_contrat_marchandises()
    {
        $contrat = Contrat::factory()->create();
        $marchandises = Marchandise::factory()
            ->count(2)
            ->create([
                'contrat_id' => $contrat->id,
            ]);

        $response = $this->getJson(
            route('api.contrats.marchandises.index', $contrat)
        );

        $response->assertOk()->assertSee($marchandises[0]->Designation);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_marchandises()
    {
        $contrat = Contrat::factory()->create();
        $data = Marchandise::factory()
            ->make([
                'contrat_id' => $contrat->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.contrats.marchandises.store', $contrat),
            $data
        );

        $this->assertDatabaseHas('marchandises', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $marchandise = Marchandise::latest('id')->first();

        $this->assertEquals($contrat->id, $marchandise->contrat_id);
    }
}
