<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Module;
use App\Models\Voyage;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModuleVoyagesTest extends TestCase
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
    public function it_gets_module_voyages()
    {
        $module = Module::factory()->create();
        $voyages = Voyage::factory()
            ->count(2)
            ->create([
                'module_id' => $module->id,
            ]);

        $response = $this->getJson(route('api.modules.voyages.index', $module));

        $response->assertOk()->assertSee($voyages[0]->TypeVoyage);
    }

    /**
     * @test
     */
    public function it_stores_the_module_voyages()
    {
        $module = Module::factory()->create();
        $data = Voyage::factory()
            ->make([
                'module_id' => $module->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.modules.voyages.store', $module),
            $data
        );

        $this->assertDatabaseHas('voyages', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $voyage = Voyage::latest('id')->first();

        $this->assertEquals($module->id, $voyage->module_id);
    }
}
