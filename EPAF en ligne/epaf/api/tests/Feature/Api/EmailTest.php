<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Email;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EmailTest extends TestCase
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
    public function it_gets_emails_list()
    {
        $emails = Email::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.emails.index'));

        $response->assertOk()->assertSee($emails[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_email()
    {
        $data = Email::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.emails.store'), $data);

        $this->assertDatabaseHas('emails', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_email()
    {
        $email = Email::factory()->create();

        $data = [];

        $response = $this->putJson(route('api.emails.update', $email), $data);

        $data['id'] = $email->id;

        $this->assertDatabaseHas('emails', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_email()
    {
        $email = Email::factory()->create();

        $response = $this->deleteJson(route('api.emails.destroy', $email));

        $this->assertModelMissing($email);

        $response->assertNoContent();
    }
}
