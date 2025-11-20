<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\ContratValidation;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratContratValidationsTest extends TestCase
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
    public function it_gets_contrat_contrat_validations()
    {
        $contrat = Contrat::factory()->create();
        $contratValidations = ContratValidation::factory()
            ->count(2)
            ->create([
                'contrat_id' => $contrat->id,
            ]);

        $response = $this->getJson(
            route('api.contrats.contrat-validations.index', $contrat)
        );

        $response->assertOk()->assertSee($contratValidations[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_contrat_validations()
    {
        $contrat = Contrat::factory()->create();
        $data = ContratValidation::factory()
            ->make([
                'contrat_id' => $contrat->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.contrats.contrat-validations.store', $contrat),
            $data
        );

        $this->assertDatabaseHas('contrat_validations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contratValidation = ContratValidation::latest('id')->first();

        $this->assertEquals($contrat->id, $contratValidation->contrat_id);
    }
}
