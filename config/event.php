<?php

/**
 * --------------------------------------------------------------------------
 * Event settings — "Glory in the Manger"
 * --------------------------------------------------------------------------
 * Edit these values to update the invitation. The venue, map link and
 * Instagram handle are intentionally placeholders for now.
 *
 * After editing, run `php artisan config:clear` if the config is cached.
 */
return [

    'title' => 'Glory in the Manger',
    'tagline' => 'A Christmas for the King',
    'subtitle' => 'Youth Light Christmas Celebration 2026',

    // Displayed dates & times ------------------------------------------------
    'date_label' => 'Sabtu, 19 Desember 2026',
    'date_short' => '19 DES 2026',
    'time_start' => '17:00 WIB',       // EDIT: exact start time
    'time_end' => 'Selesai',           // EDIT: exact finish time
    'timezone' => 'Asia/Jakarta',

    // The live countdown target (WIB / UTC+7). Update if the time changes.
    'countdown_target' => '2026-12-19T17:00:00+07:00',

    // Google Calendar: local floating time + ctz. EDIT end time if needed.
    'calendar_start' => '20261219T170000',
    'calendar_end' => '20261219T200000',
    'calendar_timezone' => 'Asia/Jakarta',

    // Venue & map ------------------------------------------------------------
    // EDIT: replace with your church / venue details and a real Maps URL.
    'venue_name' => 'Gereja Depok City Blessing',
    'venue_address' => 'Jl. Flamboyan No.77, RT.003/RW.007, Depok, Kec. Pancoran Mas, Kota Depok, Jawa Barat 16431',
    'maps_url' => 'https://maps.app.goo.gl/PBUox58Mx6Ht77g56',

    // RSVP -------------------------------------------------------------------
    'rsvp_deadline' => 'Sabtu, 12 Desember 2026',

    // Social & contact -------------------------------------------------------
    // EDIT: replace with the youth ministry's real Instagram handle.
    'instagram_url' => 'https://www.instagram.com/light_cbc/',
    'instagram_handle' => '@light_cbc',
    'whatsapp_number' => '6281936788033', // international format, no "+" or spaces
    'whatsapp_message' => 'Halo! Aku mau tanya soal Glory in the Manger 2026.',
    'contact_name' => 'ACI',

    // The two contact people printed on the official flyer.
    'contacts' => [
        ['name' => 'ACI', 'number' => '6281936788033', 'label' => '+62 819-3678-8033'],
        ['name' => 'Kevin', 'number' => '6285952249493', 'label' => '+62 859-5224-9493'],
    ],

    // Attire -----------------------------------------------------------------
    'dress_code' => 'Royal Hollywood Night',
];
