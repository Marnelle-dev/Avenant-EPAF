<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Garantie;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GarantieTest extends TestCase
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
    public function it_gets_garanties_list()
    {
        $garanties = Garantie::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.garanties.index'));

        $response->assertOk()->assertSee($garanties[0]->RisqueOrdinaires);
    }

    /**
     * @test
     */
    public function it_stores_the_garantie()
    {
        $data = Garantie::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.garanties.store'), $data);

        $this->assertDatabaseHas('garanties', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_garantie()
    {
        $garantie = Garantie::factory()->create();

        $data = [
            'RisqueOrdinaires' => $this->faker->text(255),
            'AutresRisques' => $this->faker->text(255),
            'RisquesDeGuerres' => $this->faker->text(255),
        ];

        $response = $this->putJson(
            route('api.garanties.update', $garantie),
            $data
        );

        $data['id'] = $garantie->id;

        $this->assertDatabaseHas('garanties', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_garantie()
    {
        $garantie = Garantie::factory()->create();

        $response = $this->deleteJson(
            route('api.garanties.destroy', $garantie)
        );

        $this->assertModelMissing($garantie);

        $response->assertNoContent();
    }
}
