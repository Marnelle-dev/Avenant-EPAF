<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Port;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PortTest extends TestCase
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
    public function it_gets_ports_list()
    {
        $ports = Port::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.ports.index'));

        $response->assertOk()->assertSee($ports[0]->CodePort);
    }

    /**
     * @test
     */
    public function it_stores_the_port()
    {
        $data = Port::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.ports.store'), $data);

        $this->assertDatabaseHas('ports', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_port()
    {
        $port = Port::factory()->create();

        $data = [
            'CodePort' => $this->faker->text(255),
            'Pays' => $this->faker->text(255),
            'Etat' => $this->faker->text(255),
        ];

        $response = $this->putJson(route('api.ports.update', $port), $data);

        $data['id'] = $port->id;

        $this->assertDatabaseHas('ports', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_port()
    {
        $port = Port::factory()->create();

        $response = $this->deleteJson(route('api.ports.destroy', $port));

        $this->assertModelMissing($port);

        $response->assertNoContent();
    }
}
