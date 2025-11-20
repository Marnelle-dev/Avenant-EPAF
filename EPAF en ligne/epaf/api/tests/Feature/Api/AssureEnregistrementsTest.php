<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Assure;
use App\Models\Enregistrement;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AssureEnregistrementsTest extends TestCase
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
    public function it_gets_assure_enregistrements()
    {
        $assure = Assure::factory()->create();
        $enregistrements = Enregistrement::factory()
            ->count(2)
            ->create([
                'assure_id' => $assure->id,
            ]);

        $response = $this->getJson(
            route('api.assures.enregistrements.index', $assure)
        );

        $response->assertOk()->assertSee($enregistrements[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_assure_enregistrements()
    {
        $assure = Assure::factory()->create();
        $data = Enregistrement::factory()
            ->make([
                'assure_id' => $assure->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.assures.enregistrements.store', $assure),
            $data
        );

        $this->assertDatabaseHas('enregistrements', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $enregistrement = Enregistrement::latest('id')->first();

        $this->assertEquals($assure->id, $enregistrement->assure_id);
    }
}
