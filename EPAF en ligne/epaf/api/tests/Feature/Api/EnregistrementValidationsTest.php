<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Validation;
use App\Models\Enregistrement;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EnregistrementValidationsTest extends TestCase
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
    public function it_gets_enregistrement_validations()
    {
        $enregistrement = Enregistrement::factory()->create();
        $validations = Validation::factory()
            ->count(2)
            ->create([
                'enregistrement_id' => $enregistrement->id,
            ]);

        $response = $this->getJson(
            route('api.enregistrements.validations.index', $enregistrement)
        );

        $response->assertOk()->assertSee($validations[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_enregistrement_validations()
    {
        $enregistrement = Enregistrement::factory()->create();
        $data = Validation::factory()
            ->make([
                'enregistrement_id' => $enregistrement->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.enregistrements.validations.store', $enregistrement),
            $data
        );

        $this->assertDatabaseHas('validations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $validation = Validation::latest('id')->first();

        $this->assertEquals(
            $enregistrement->id,
            $validation->enregistrement_id
        );
    }
}
