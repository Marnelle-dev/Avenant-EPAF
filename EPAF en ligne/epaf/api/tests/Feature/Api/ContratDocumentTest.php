<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\ContratDocument;

use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratDocumentTest extends TestCase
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
    public function it_gets_contrat_documents_list()
    {
        $contratDocuments = ContratDocument::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.contrat-documents.index'));

        $response->assertOk()->assertSee($contratDocuments[0]->NomDocument);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_document()
    {
        $data = ContratDocument::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(
            route('api.contrat-documents.store'),
            $data
        );

        $this->assertDatabaseHas('contrat_documents', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_contrat_document()
    {
        $contratDocument = ContratDocument::factory()->create();

        $contrat = Contrat::factory()->create();

        $data = [
            'NomDocument' => $this->faker->text(255),
            'DocumentPath' => $this->faker->text(255),
            'contrat_id' => $contrat->id,
        ];

        $response = $this->putJson(
            route('api.contrat-documents.update', $contratDocument),
            $data
        );

        $data['id'] = $contratDocument->id;

        $this->assertDatabaseHas('contrat_documents', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_contrat_document()
    {
        $contratDocument = ContratDocument::factory()->create();

        $response = $this->deleteJson(
            route('api.contrat-documents.destroy', $contratDocument)
        );

        $this->assertModelMissing($contratDocument);

        $response->assertNoContent();
    }
}
