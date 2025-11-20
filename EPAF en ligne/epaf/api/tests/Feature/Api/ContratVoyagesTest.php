<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Voyage;
use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratVoyagesTest extends TestCase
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
    public function it_gets_contrat_voyages()
    {
        $contrat = Contrat::factory()->create();
        $voyages = Voyage::factory()
            ->count(2)
            ->create([
                'contrat_id' => $contrat->id,
            ]);

        $response = $this->getJson(
            route('api.contrats.voyages.index', $contrat)
        );

        $response->assertOk()->assertSee($voyages[0]->TypeVoyage);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_voyages()
    {
        $contrat = Contrat::factory()->create();
        $data = Voyage::factory()
            ->make([
                'contrat_id' => $contrat->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.contrats.voyages.store', $contrat),
            $data
        );

        $this->assertDatabaseHas('voyages', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $voyage = Voyage::latest('id')->first();

        $this->assertEquals($contrat->id, $voyage->contrat_id);
    }
}
