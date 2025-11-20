<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Statut;
use App\Models\Module;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StatutModulesTest extends TestCase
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
    public function it_gets_statut_modules()
    {
        $statut = Statut::factory()->create();
        $modules = Module::factory()
            ->count(2)
            ->create([
                'statut_id' => $statut->id,
            ]);

        $response = $this->getJson(route('api.statuts.modules.index', $statut));

        $response->assertOk()->assertSee($modules[0]->CodeModule);
    }

    /**
     * @test
     */
    public function it_stores_the_statut_modules()
    {
        $statut = Statut::factory()->create();
        $data = Module::factory()
            ->make([
                'statut_id' => $statut->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.statuts.modules.store', $statut),
            $data
        );

        $this->assertDatabaseHas('modules', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $module = Module::latest('id')->first();

        $this->assertEquals($statut->id, $module->statut_id);
    }
}
