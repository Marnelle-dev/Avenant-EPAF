<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Adminguot;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminguotTest extends TestCase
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
    public function it_gets_adminguots_list()
    {
        $adminguots = Adminguot::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.adminguots.index'));

        $response->assertOk()->assertSee($adminguots[0]->username);
    }

    /**
     * @test
     */
    public function it_stores_the_adminguot()
    {
        $data = Adminguot::factory()
            ->make()
            ->toArray();
        $data['password'] = \Str::random('8');

        $response = $this->postJson(route('api.adminguots.store'), $data);

        unset($data['password']);

        $this->assertDatabaseHas('adminguots', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_adminguot()
    {
        $adminguot = Adminguot::factory()->create();

        $data = [
            'username' => $this->faker->text(255),
            'nomprenom' => $this->faker->text(255),
            'email' => $this->faker->email,
            'mobile' => $this->faker->phoneNumber,
            'etat' => $this->faker->text(255),
        ];

        $data['password'] = \Str::random('8');

        $response = $this->putJson(
            route('api.adminguots.update', $adminguot),
            $data
        );

        unset($data['password']);

        $data['id'] = $adminguot->id;

        $this->assertDatabaseHas('adminguots', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_adminguot()
    {
        $adminguot = Adminguot::factory()->create();

        $response = $this->deleteJson(
            route('api.adminguots.destroy', $adminguot)
        );

        $this->assertModelMissing($adminguot);

        $response->assertNoContent();
    }
}
