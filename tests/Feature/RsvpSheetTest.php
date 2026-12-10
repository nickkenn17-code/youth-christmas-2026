<?php

namespace Tests\Feature;

use App\Models\Rsvp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RsvpSheetTest extends TestCase
{
    use RefreshDatabase;

    private function configureSheet(): void
    {
        config([
            'services.rsvp_sheet.url' => 'https://script.google.test/exec',
            'services.rsvp_sheet.secret' => 'test-secret',
        ]);
    }

    public function test_an_rsvp_is_mirrored_to_the_google_sheet(): void
    {
        $this->configureSheet();
        Http::fake(['*' => Http::response(['ok' => true], 200)]);

        $this->postJson('/rsvp', [
            'full_name' => 'Alexandra Grace',
            'whatsapp' => '+62 812 3456 7890',
            'attendance' => 'yes',
            'guest_count' => 1,
        ])->assertCreated();

        $rsvp = Rsvp::firstOrFail();

        Http::assertSent(function ($request) use ($rsvp) {
            return $request->url() === 'https://script.google.test/exec'
                && $request['secret'] === 'test-secret'
                && $request['pass_number'] === $rsvp->passNumber()
                && $request['full_name'] === 'Alexandra Grace'
                && $request['whatsapp'] === '+62 812 3456 7890'
                && $request['attendance'] === 'yes'
                && $request['guest_count'] === 1;
        });
    }

    public function test_an_rsvp_still_succeeds_when_the_google_sheet_fails(): void
    {
        $this->configureSheet();
        Http::fake(['*' => Http::response(['ok' => false, 'error' => 'boom'], 500)]);

        $this->postJson('/rsvp', [
            'full_name' => 'Daniel Reyes',
            'whatsapp' => '081234567890',
            'attendance' => 'maybe',
        ])->assertCreated();

        $this->assertDatabaseHas('rsvps', [
            'full_name' => 'Daniel Reyes',
            'attendance' => 'maybe',
        ]);

        Http::assertSentCount(1);
    }

    public function test_the_google_sheet_is_skipped_when_not_configured(): void
    {
        config([
            'services.rsvp_sheet.url' => null,
            'services.rsvp_sheet.secret' => null,
        ]);
        Http::fake();

        $this->postJson('/rsvp', [
            'full_name' => 'Alexandra Grace',
            'whatsapp' => '+62 812 3456 7890',
            'attendance' => 'yes',
        ])->assertCreated();

        Http::assertNothingSent();
    }

    public function test_the_sync_command_resends_rsvps(): void
    {
        $this->configureSheet();
        Http::fake(['*' => Http::response(['ok' => true], 200)]);

        $rsvp = Rsvp::create([
            'full_name' => 'Alexandra Grace',
            'whatsapp' => '+62 812 3456 7890',
            'attendance' => 'yes',
            'guest_count' => 2,
        ]);

        $this->artisan('rsvp:sync-sheet')
            ->expectsOutput("Synced {$rsvp->passNumber()}")
            ->assertExitCode(0);

        Http::assertSent(fn ($request) => $request['pass_number'] === $rsvp->passNumber());
    }
}
