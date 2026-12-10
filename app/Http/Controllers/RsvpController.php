<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;
use App\Services\RsvpSheet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RsvpController extends Controller
{
    /**
     * Store a new RSVP and return either a JSON pass or a redirect.
     */
    public function store(Request $request, RsvpSheet $sheet): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'whatsapp' => [
                'required',
                'string',
                'min:8',
                'max:25',
                'regex:/^\+?[0-9\s\-().]+$/',
                // Guard against strings that are only spaces or punctuation.
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (strlen(preg_replace('/\D/', '', (string) $value)) < 8) {
                        $fail('Please enter a valid WhatsApp number (at least 8 digits).');
                    }
                },
            ],
            'attendance' => ['required', Rule::in(['yes', 'maybe'])],
            'guest_count' => ['nullable', 'integer', 'min:0', 'max:10'],
        ], [
            'full_name.required' => 'Please tell us your full name.',
            'full_name.min' => 'Your name should be at least 2 characters.',
            'whatsapp.required' => 'We need a WhatsApp number to reach you.',
            'whatsapp.min' => 'Please enter a valid WhatsApp number (at least 8 digits).',
            'whatsapp.regex' => 'Please enter a valid WhatsApp number (digits, +, spaces, or dashes).',
            'attendance.required' => 'Please let us know if you can join us.',
            'attendance.in' => 'Please choose a valid attendance option.',
            'guest_count.integer' => 'The guest count must be a whole number.',
            'guest_count.max' => 'Please contact us directly for more than 10 guests.',
        ]);

        $validated['guest_count'] = (int) ($validated['guest_count'] ?? 0);

        $rsvp = Rsvp::create($validated);

        // Mirror to the shared Google Sheet. Failures are logged inside the
        // service and never block the guest's confirmation.
        $sheet->sync($rsvp);

        // AJAX / fetch submissions receive the rendered pass as HTML so the
        // page can swap the form for the golden ticket without a reload.
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Your Pass is ready.',
                'pass' => view('christmas.partials.vip-pass', ['rsvp' => $rsvp])->render(),
            ], 201);
        }

        return redirect()
            ->route('christmas.index')
            ->with('rsvp_submitted', $rsvp->id)
            ->with('success', 'Your RSVP has been received. See you at the manger!');
    }
}
