<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Assure;
use App\Models\TypeAssure;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TypeAssureAssuresTest extends TestCase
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
    public function it_gets_type_assure_assures()
    {
        $typeAssure = TypeAssure::factory()->create();
        $assures = Assure::factory()
            ->count(2)
            ->create([
                'type_assure_id' => $typeAssure->id,
            ]);

        $response = $this->getJson(
            route('api.type-assures.assures.index', $typeAssure)
        );

        $response->assertOk()->assertSee($assures[0]->AssureNom);
    }

    /**
     * @test
     */
    public function it_stores_the_type_assure_assures()
    {
        $typeAssure = TypeAssure::factory()->create();
        $data = Assure::factory()
            ->make([
                'type_assure_id' => $typeAssure->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.type-assures.assures.store', $typeAssure),
            $data
        );

        $this->assertDatabaseHas('assures', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $assure = Assure::latest('id')->first();

        $this->assertEquals($typeAssure->id, $assure->type_assure_id);
    }
}
