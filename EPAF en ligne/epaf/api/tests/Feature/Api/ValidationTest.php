<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Validation;

use App\Models\Enregistrement;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ValidationTest extends TestCase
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
    public function it_gets_validations_list()
    {
        $validations = Validation::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.validations.index'));

        $response->assertOk()->assertSee($validations[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_validation()
    {
        $data = Validation::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.validations.store'), $data);

        $this->assertDatabaseHas('validations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_validation()
    {
        $validation = Validation::factory()->create();

        $user = User::factory()->create();
        $enregistrement = Enregistrement::factory()->create();

        $data = [
            'user_id' => $user->id,
            'enregistrement_id' => $enregistrement->id,
        ];

        $response = $this->putJson(
            route('api.validations.update', $validation),
            $data
        );

        $data['id'] = $validation->id;

        $this->assertDatabaseHas('validations', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_validation()
    {
        $validation = Validation::factory()->create();

        $response = $this->deleteJson(
            route('api.validations.destroy', $validation)
        );

        $this->assertModelMissing($validation);

        $response->assertNoContent();
    }
}
