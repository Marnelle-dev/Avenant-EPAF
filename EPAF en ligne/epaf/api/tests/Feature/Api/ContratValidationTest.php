<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\ContratValidation;

use App\Models\Contrat;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContratValidationTest extends TestCase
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
    public function it_gets_contrat_validations_list()
    {
        $contratValidations = ContratValidation::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.contrat-validations.index'));

        $response->assertOk()->assertSee($contratValidations[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_contrat_validation()
    {
        $data = ContratValidation::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(
            route('api.contrat-validations.store'),
            $data
        );

        $this->assertDatabaseHas('contrat_validations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_contrat_validation()
    {
        $contratValidation = ContratValidation::factory()->create();

        $contrat = Contrat::factory()->create();
        $user = User::factory()->create();

        $data = [
            'contrat_id' => $contrat->id,
            'user_id' => $user->id,
        ];

        $response = $this->putJson(
            route('api.contrat-validations.update', $contratValidation),
            $data
        );

        $data['id'] = $contratValidation->id;

        $this->assertDatabaseHas('contrat_validations', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_contrat_validation()
    {
        $contratValidation = ContratValidation::factory()->create();

        $response = $this->deleteJson(
            route('api.contrat-validations.destroy', $contratValidation)
        );

        $this->assertModelMissing($contratValidation);

        $response->assertNoContent();
    }
}
