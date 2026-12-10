<?php

namespace App\Services;

use App\Models\Rsvp;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RsvpSheet
{
    /**
     * Whether the Google Sheet webhook is configured.
     */
    public function configured(): bool
    {
        return filled(config('services.rsvp_sheet.url'))
            && filled(config('services.rsvp_sheet.secret'));
    }

    /**
     * Mirror one RSVP to the Google Sheet.
     *
     * A failure here must never block the guest's RSVP: the database row is
     * the source of truth, and the Apps Script side skips duplicate pass
     * numbers, so this can safely be retried.
     */
    public function sync(Rsvp $rsvp): bool
    {
        if (! $this->configured()) {
            return false;
        }

        try {
            $response = Http::asJson()
                ->connectTimeout(3)
                ->timeout(6)
                ->post((string) config('services.rsvp_sheet.url'), [
                    'secret' => (string) config('services.rsvp_sheet.secret'),
                    'pass_number' => $rsvp->passNumber(),
                    'full_name' => $rsvp->full_name,
                    'whatsapp' => $rsvp->whatsapp,
                    'attendance' => $rsvp->attendance,
                    'guest_count' => $rsvp->guest_count,
                ]);

            if ($response->successful() && $response->json('ok') === true) {
                return true;
            }

            Log::warning('RSVP sheet sync failed.', [
                'rsvp_id' => $rsvp->id,
                'status' => $response->status(),
                'error' => $response->json('error'),
            ]);
        } catch (ConnectionException $exception) {
            Log::warning('RSVP sheet sync connection failed.', [
                'rsvp_id' => $rsvp->id,
                'error' => $exception->getMessage(),
            ]);
        } catch (Throwable $exception) {
            Log::warning('RSVP sheet sync error.', [
                'rsvp_id' => $rsvp->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return false;
    }
}
