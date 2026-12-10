<?php

namespace Tests\Feature;

use App\Models\Rsvp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RsvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_invitation_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Glory in the Manger')
            ->assertSee('Reserve Your Seat')
            ->assertSee('Royal Hollywood Attire');
    }

    public function test_a_guest_can_rsvp_without_javascript(): void
    {
        $response = $this->post('/rsvp', [
            'full_name' => 'Alexandra Grace',
            'whatsapp' => '+62 812 3456 7890',
            'attendance' => 'yes',
            'guest_count' => 2,
        ]);

        $response->assertRedirect(route('christmas.index'));
        $response->assertSessionHas('rsvp_submitted');

        $this->assertDatabaseHas('rsvps', [
            'full_name' => 'Alexandra Grace',
            'attendance' => 'yes',
            'guest_count' => 2,
        ]);

        // The redirect renders the personalized Royal VIP Pass.
        $this->get(route('christmas.index'))
            ->assertOk()
            ->assertSee('Thank You')
            ->assertSee('Alexandra Grace')
            ->assertSee('Light-2026-0001');
    }

    public function test_guest_count_defaults_to_zero(): void
    {
        $this->post('/rsvp', [
            'full_name' => 'Daniel Reyes',
            'whatsapp' => '081234567890',
            'attendance' => 'maybe',
        ])->assertRedirect(route('christmas.index'));

        $rsvp = Rsvp::firstOrFail();

        $this->assertSame(0, $rsvp->guest_count);
        $this->assertFalse($rsvp->isConfirmed());
    }

    public function test_an_ajax_rsvp_returns_the_rendered_pass(): void
    {
        $response = $this->postJson('/rsvp', [
            'full_name' => 'Alexandra Grace',
            'whatsapp' => '+62 812 3456 7890',
            'attendance' => 'yes',
            'guest_count' => 1,
        ]);

        $response->assertCreated()
            ->assertJson([
                'ok' => true,
                'message' => 'Your Pass is ready.',
            ])
            ->assertJsonPath('pass', fn (string $pass) => str_contains($pass, 'Thank You')
                && str_contains($pass, 'Alexandra Grace')
                && str_contains($pass, 'Light-2026-0001'));
    }

    public function test_rsvp_validation_rejects_invalid_input(): void
    {
        $response = $this->postJson('/rsvp', [
            'full_name' => 'A',
            'whatsapp' => 'abc',
            'attendance' => 'no',
            'guest_count' => 99,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['full_name', 'whatsapp', 'attendance', 'guest_count']);
    }
}
