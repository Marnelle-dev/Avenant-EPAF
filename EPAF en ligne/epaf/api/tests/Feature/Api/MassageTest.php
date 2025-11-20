<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Massage;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MassageTest extends TestCase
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
    public function it_gets_massages_list()
    {
        $massages = Massage::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.massages.index'));

        $response->assertOk()->assertSee($massages[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_massage()
    {
        $data = Massage::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.massages.store'), $data);

        $this->assertDatabaseHas('massages', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_massage()
    {
        $massage = Massage::factory()->create();

        $data = [];

        $response = $this->putJson(
            route('api.massages.update', $massage),
            $data
        );

        $data['id'] = $massage->id;

        $this->assertDatabaseHas('massages', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_massage()
    {
        $massage = Massage::factory()->create();

        $response = $this->deleteJson(route('api.massages.destroy', $massage));

        $this->assertModelMissing($massage);

        $response->assertNoContent();
    }
}
