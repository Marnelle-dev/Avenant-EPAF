<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Poste;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PosteTest extends TestCase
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
    public function it_gets_postes_list()
    {
        $postes = Poste::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.postes.index'));

        $response->assertOk()->assertSee($postes[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_poste()
    {
        $data = Poste::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.postes.store'), $data);

        $this->assertDatabaseHas('postes', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_poste()
    {
        $poste = Poste::factory()->create();

        $data = [];

        $response = $this->putJson(route('api.postes.update', $poste), $data);

        $data['id'] = $poste->id;

        $this->assertDatabaseHas('postes', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_poste()
    {
        $poste = Poste::factory()->create();

        $response = $this->deleteJson(route('api.postes.destroy', $poste));

        $this->assertModelMissing($poste);

        $response->assertNoContent();
    }
}
