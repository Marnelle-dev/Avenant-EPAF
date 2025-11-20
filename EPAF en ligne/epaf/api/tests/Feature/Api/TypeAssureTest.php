<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\TypeAssure;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TypeAssureTest extends TestCase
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
    public function it_gets_type_assures_list()
    {
        $typeAssures = TypeAssure::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.type-assures.index'));

        $response->assertOk()->assertSee($typeAssures[0]->Description);
    }

    /**
     * @test
     */
    public function it_stores_the_type_assure()
    {
        $data = TypeAssure::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.type-assures.store'), $data);

        $this->assertDatabaseHas('type_assures', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_type_assure()
    {
        $typeAssure = TypeAssure::factory()->create();

        $data = [
            'Description' => $this->faker->text(255),
        ];

        $response = $this->putJson(
            route('api.type-assures.update', $typeAssure),
            $data
        );

        $data['id'] = $typeAssure->id;

        $this->assertDatabaseHas('type_assures', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_type_assure()
    {
        $typeAssure = TypeAssure::factory()->create();

        $response = $this->deleteJson(
            route('api.type-assures.destroy', $typeAssure)
        );

        $this->assertModelMissing($typeAssure);

        $response->assertNoContent();
    }
}
