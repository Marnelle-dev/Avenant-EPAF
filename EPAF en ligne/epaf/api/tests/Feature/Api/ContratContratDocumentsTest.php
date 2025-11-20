<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Contrat;
use App\Models\ContratDocument;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratContratDocumentsTest extends TestCase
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
    public function it_gets_contrat_contrat_documents()
    {
        $contrat = Contrat::factory()->create();
        $contratDocuments = ContratDocument::factory()
            ->count(2)
            ->create([
                'contrat_id' => $contrat->id,
            ]);

        $response = $this->getJson(
            route('api.contrats.contrat-documents.index', $contrat)
        );

        $response->assertOk()->assertSee($contratDocuments[0]->NomDocument);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_contrat_documents()
    {
        $contrat = Contrat::factory()->create();
        $data = ContratDocument::factory()
            ->make([
                'contrat_id' => $contrat->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.contrats.contrat-documents.store', $contrat),
            $data
        );

        $this->assertDatabaseHas('contrat_documents', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contratDocument = ContratDocument::latest('id')->first();

        $this->assertEquals($contrat->id, $contratDocument->contrat_id);
    }
}
