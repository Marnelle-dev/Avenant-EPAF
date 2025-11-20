<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\ContratValidation;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserContratValidationsTest extends TestCase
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
    public function it_gets_user_contrat_validations()
    {
        $user = User::factory()->create();
        $contratValidations = ContratValidation::factory()
            ->count(2)
            ->create([
                'user_id' => $user->id,
            ]);

        $response = $this->getJson(
            route('api.users.contrat-validations.index', $user)
        );

        $response->assertOk()->assertSee($contratValidations[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_user_contrat_validations()
    {
        $user = User::factory()->create();
        $data = ContratValidation::factory()
            ->make([
                'user_id' => $user->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.users.contrat-validations.store', $user),
            $data
        );

        $this->assertDatabaseHas('contrat_validations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $contratValidation = ContratValidation::latest('id')->first();

        $this->assertEquals($user->id, $contratValidation->user_id);
    }
}
