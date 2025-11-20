<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Pays;

use App\Models\Statut;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaysTest extends TestCase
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
    public function it_gets_all_pays_list()
    {
        $allPays = Pays::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.all-pays.index'));

        $response->assertOk()->assertSee($allPays[0]->NomPays);
    }

    /**
     * @test
     */
    public function it_stores_the_pays()
    {
        $data = Pays::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.all-pays.store'), $data);

        $this->assertDatabaseHas('pays', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_pays()
    {
        $pays = Pays::factory()->create();

        $statut = Statut::factory()->create();

        $data = [
            'NomPays' => $this->faker->text(255),
            'statut_id' => $statut->id,
        ];

        $response = $this->putJson(route('api.all-pays.update', $pays), $data);

        $data['id'] = $pays->id;

        $this->assertDatabaseHas('pays', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_pays()
    {
        $pays = Pays::factory()->create();

        $response = $this->deleteJson(route('api.all-pays.destroy', $pays));

        $this->assertModelMissing($pays);

        $response->assertNoContent();
    }
}
