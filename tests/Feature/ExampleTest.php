<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_conferences_and_switch_language(): void
    {
        $this->seed();

        $conference = Conference::firstOrFail();

        $this->get('/')->assertOk()->assertSee($conference->title);
        $this->get(route('conferences.show', $conference))->assertOk();
        $this->get('/conferences/999999')->assertNotFound();
        $this->get(route('conferences.create'))->assertRedirect(route('login'));
        $this->delete(route('conferences.destroy', $conference))->assertRedirect(route('login'));

        $this->from('/')->post(route('language.update', 'en'))->assertRedirect('/');
        $this->get('/')->assertSee('Conference Management')->assertDontSee('New conference');
    }

    public function test_an_administrator_can_manage_capacity_and_sign_out(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('conferences.index'));
        $this->assertAuthenticatedAs($user);

        $data = [
            'title' => 'Example conference',
            'description' => 'Example description',
            'conference_date' => '2027-03-12',
            'address' => 'Example address',
            'capacity' => 80,
        ];

        $this->post(route('conferences.store'), $data)->assertRedirect();
        $conference = Conference::firstOrFail();

        $this->from(route('conferences.edit', $conference))
            ->put(route('conferences.update', $conference), [...$data, 'capacity' => -1])
            ->assertSessionHasErrors('capacity');
        $this->assertSame(80, $conference->fresh()->capacity);

        $this->put(route('conferences.update', $conference), [...$data, 'capacity' => 90])
            ->assertRedirect(route('conferences.show', $conference));
        $this->assertSame(90, $conference->fresh()->capacity);

        $this->delete(route('conferences.destroy', $conference))
            ->assertRedirect(route('conferences.index'));
        $this->assertDatabaseMissing('conferences', ['id' => $conference->id]);

        $this->post(route('logout'))->assertRedirect(route('conferences.index'));
        $this->assertGuest();
    }
}
