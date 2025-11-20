<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Enregistrement;

use App\Models\Assure;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EnregistrementTest extends TestCase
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
    public function it_gets_enregistrements_list()
    {
        $enregistrements = Enregistrement::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.enregistrements.index'));

        $response->assertOk()->assertSee($enregistrements[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_enregistrement()
    {
        $data = Enregistrement::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.enregistrements.store'), $data);

        $this->assertDatabaseHas('enregistrements', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_enregistrement()
    {
        $enregistrement = Enregistrement::factory()->create();

        $assure = Assure::factory()->create();

        $data = [
            'assure_id' => $assure->id,
        ];

        $response = $this->putJson(
            route('api.enregistrements.update', $enregistrement),
            $data
        );

        $data['id'] = $enregistrement->id;

        $this->assertDatabaseHas('enregistrements', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_enregistrement()
    {
        $enregistrement = Enregistrement::factory()->create();

        $response = $this->deleteJson(
            route('api.enregistrements.destroy', $enregistrement)
        );

        $this->assertModelMissing($enregistrement);

        $response->assertNoContent();
    }
}
