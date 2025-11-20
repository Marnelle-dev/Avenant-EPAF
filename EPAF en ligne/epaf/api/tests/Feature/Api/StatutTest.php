<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutTest extends TestCase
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
    public function it_gets_statuts_list()
    {
        $statuts = Statut::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.statuts.index'));

        $response->assertOk()->assertSee($statuts[0]->nomstatut);
    }

    /**
     * @test
     */
    public function it_stores_the_statut()
    {
        $data = Statut::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.statuts.store'), $data);

        $this->assertDatabaseHas('statuts', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_statut()
    {
        $statut = Statut::factory()->create();

        $data = [
            'nomstatut' => $this->faker->text(255),
            'statutentite' => $this->faker->text(255),
        ];

        $response = $this->putJson(route('api.statuts.update', $statut), $data);

        $data['id'] = $statut->id;

        $this->assertDatabaseHas('statuts', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_statut()
    {
        $statut = Statut::factory()->create();

        $response = $this->deleteJson(route('api.statuts.destroy', $statut));

        $this->assertModelMissing($statut);

        $response->assertNoContent();
    }
}
