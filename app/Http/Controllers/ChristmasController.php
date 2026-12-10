<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;

class ChristmasController extends Controller
{
    /**
     * Display the "Glory in the Manger" invitation.
     */
    public function index()
    {
        // When a guest RSVPs without JavaScript, the controller flashes the
        // new record's ID so we can render their Royal VIP Pass immediately.
        $rsvp = null;

        if ($id = session('rsvp_submitted')) {
            $rsvp = Rsvp::find($id);
        }

        $passHtml = $rsvp
            ? view('christmas.partials.vip-pass', ['rsvp' => $rsvp])->render()
            : '';

        return view('christmas.index', [
            'rsvp' => $rsvp,
            'passHtml' => $passHtml,
        ]);
    }
}
