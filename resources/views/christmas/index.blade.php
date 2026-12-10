@extends('layouts.app')

@section('title', config('event.title').' — '.config('event.subtitle'))

@section('content')
    @php
        // Editable event values live in config/event.php.
        $calendarUrl = 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => config('event.title').' — '.config('event.subtitle'),
            'dates' => config('event.calendar_start').'/'.config('event.calendar_end'),
            'ctz' => config('event.calendar_timezone'),
            'details' => 'A Christmas premiere for the King. Worship, drama, dinner, and wonder. Dress code: '.config('event.dress_code').' (hitam, burgundy, emerald). RSVP before '.config('event.rsvp_deadline').'.',
            'location' => config('event.venue_name').', '.config('event.venue_address'),
        ], '', '&', PHP_QUERY_RFC3986);

        // Safely re-hydrate the form after a standard (non-JS) validation error.
        $oldAttendance = in_array(old('attendance'), ['yes', 'maybe'], true) ? old('attendance') : 'yes';
        $oldGuestCount = min(10, max(0, (int) old('guest_count', 0)));

        // Snowfall: position, size, duration, delay, horizontal drift.
        $flakes = [
            ['x' => '6%',  's' => '2px',   'd' => '18s', 'delay' => '-3s',  'drift' => '18px'],
            ['x' => '14%', 's' => '3px',   'd' => '24s', 'delay' => '-11s', 'drift' => '-16px'],
            ['x' => '22%', 's' => '2px',   'd' => '15s', 'delay' => '-7s',  'drift' => '24px'],
            ['x' => '30%', 's' => '4px',   'd' => '28s', 'delay' => '-19s', 'drift' => '-22px'],
            ['x' => '38%', 's' => '2px',   'd' => '20s', 'delay' => '-2s',  'drift' => '14px'],
            ['x' => '46%', 's' => '3px',   'd' => '16s', 'delay' => '-13s', 'drift' => '-28px'],
            ['x' => '54%', 's' => '2px',   'd' => '23s', 'delay' => '-9s',  'drift' => '20px'],
            ['x' => '62%', 's' => '3px',   'd' => '27s', 'delay' => '-21s', 'drift' => '-14px'],
            ['x' => '70%', 's' => '2px',   'd' => '14s', 'delay' => '-5s',  'drift' => '26px'],
            ['x' => '78%', 's' => '4px',   'd' => '26s', 'delay' => '-17s', 'drift' => '-18px'],
            ['x' => '86%', 's' => '2px',   'd' => '19s', 'delay' => '-1s',  'drift' => '12px'],
            ['x' => '94%', 's' => '3px',   'd' => '22s', 'delay' => '-15s', 'drift' => '-24px'],
            ['x' => '10%', 's' => '1.5px', 'd' => '30s', 'delay' => '-23s', 'drift' => '16px'],
            ['x' => '34%', 's' => '2.5px', 'd' => '25s', 'delay' => '-6s',  'drift' => '-20px'],
            ['x' => '58%', 's' => '1.5px', 'd' => '32s', 'delay' => '-27s', 'drift' => '22px'],
            ['x' => '82%', 's' => '2.5px', 'd' => '21s', 'delay' => '-12s', 'drift' => '-12px'],
        ];
    @endphp

    {{-- Continuous, page-wide snowfall inside the invitation column. --}}
    <div class="snow-fall" aria-hidden="true">
        @foreach ($flakes as $flake)
            <span style="--x: {{ $flake['x'] }}; --s: {{ $flake['s'] }}; --d: {{ $flake['d'] }}; --delay: {{ $flake['delay'] }}; --drift: {{ $flake['drift'] }};"></span>
        @endforeach
    </div>

    {{-- ================================================================
         MINIMAL TOP BAR
    ================================================================= --}}
    <header class="sticky top-0 z-50 border-b border-gold-500/15 bg-velvet-950/80 pt-[env(safe-area-inset-top)] backdrop-blur-md">
        <div class="flex h-14 items-center justify-between px-5">
            <a href="#main" class="font-display text-[1.05rem] font-medium tracking-[0.08em] text-ivory">
                Youth Light <span class="text-gold-500">’26</span>
                <span class="sr-only">— kembali ke atas</span>
            </a>

            <a href="#rsvp" class="border-b border-gold-500/40 pb-0.5 font-mono text-[9px] font-medium uppercase tracking-[0.24em] text-gold-200 transition-colors hover:border-gold-200 hover:text-ivory">
                RSVP →
            </a>
        </div>
    </header>

    {{-- ================================================================
         EDITORIAL HERO — a royal Christmas premiere
    ================================================================= --}}
    <section id="top" class="hero relative flex min-h-[100dvh] flex-col overflow-hidden" aria-labelledby="hero-title">
        {{-- Optional atmosphere image. Drop a photo at public/images/hero-royal-bg.jpg --}}
        @if (file_exists(public_path('images/hero-royal-bg.jpg')))
            <div class="hero-media" style="background-image: url('{{ asset('images/hero-royal-bg.jpg') }}');" aria-hidden="true"></div>
        @endif
        <div class="hero-vignette" aria-hidden="true"></div>

        {{-- A run of warm bulbs: cinema marquee meets Christmas lights. --}}
        <div class="marquee-lights absolute inset-x-0 top-16 z-[1] border-t border-gold-500/10" aria-hidden="true"></div>

        {{-- The Christmas star over Bethlehem, glowing above the title. --}}
        <div class="pointer-events-none absolute inset-x-0 top-[4.5rem] z-[1] flex justify-center" aria-hidden="true">
            <div class="relative flex h-24 w-24 items-center justify-center">
                <div class="absolute h-24 w-24 rounded-full bg-gold-300/20 blur-2xl"></div>
                <svg class="star-twinkle relative h-11 w-11 text-gold-200" viewBox="0 0 64 64" fill="currentColor" style="filter: drop-shadow(0 0 10px rgba(242, 220, 168, 0.35));">
                    <path d="M32 2c2.4 17.6 10 25.2 27.6 27.6C42 32 34.4 39.6 32 57.2 29.6 39.6 22 32 4.4 29.6 22 27.2 29.6 19.6 32 2Z"/>
                </svg>
            </div>
        </div>

        {{-- Christmas star and snowflakes, drawn as fine gold line work. --}}
        <svg class="star-twinkle pointer-events-none absolute right-2 top-[46%] z-[1] h-28 w-28 text-gold-400/10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
            <path d="M32 2c2.4 17.6 10 25.2 27.6 27.6C42 32 34.4 39.6 32 57.2 29.6 39.6 22 32 4.4 29.6 22 27.2 29.6 19.6 32 2Z"/>
        </svg>

        <svg class="star-twinkle pointer-events-none absolute left-[16%] top-[40%] z-[1] h-3 w-3 text-gold-200/45" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true" style="animation-delay: -2.4s;">
            <path d="M32 2c2.4 17.6 10 25.2 27.6 27.6C42 32 34.4 39.6 32 57.2 29.6 39.6 22 32 4.4 29.6 22 27.2 29.6 19.6 32 2Z"/>
        </svg>

        <svg class="star-twinkle pointer-events-none absolute right-[20%] top-[62%] z-[1] h-2.5 w-2.5 text-gold-200/40" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true" style="animation-delay: -4.1s;">
            <path d="M32 2c2.4 17.6 10 25.2 27.6 27.6C42 32 34.4 39.6 32 57.2 29.6 39.6 22 32 4.4 29.6 22 27.2 29.6 19.6 32 2Z"/>
        </svg>

        <svg class="snowflake-slow pointer-events-none absolute right-4 top-24 z-[1] h-24 w-24 text-gold-200/10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="0.8" stroke-linecap="round" aria-hidden="true">
            <path d="M32 5v54M8.6 18.5l46.8 27M55.4 18.5L8.6 45.5"/>
            <path d="M32 5l-5 6M32 5l5 6M32 59l-5-6M32 59l5-6"/>
            <path d="M8.6 18.5l7.8 1M8.6 18.5l2.4 7.6M55.4 45.5l-7.8-1M55.4 45.5l-2.4-7.6"/>
            <path d="M55.4 18.5l-7.8 1M55.4 18.5l-2.4 7.6M8.6 45.5l7.8-1M8.6 45.5l2.4-7.6"/>
            <circle cx="32" cy="32" r="2.5"/>
        </svg>

        <svg class="snowflake-slow pointer-events-none absolute left-5 top-[32%] z-[1] h-12 w-12 text-ivory/10" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="0.8" stroke-linecap="round" aria-hidden="true" style="animation-direction: reverse;">
            <path d="M32 5v54M8.6 18.5l46.8 27M55.4 18.5L8.6 45.5"/>
            <path d="M32 5l-5 6M32 5l5 6M32 59l-5-6M32 59l5-6"/>
            <circle cx="32" cy="32" r="2.5"/>
        </svg>

        <span class="hero-corner left-4 top-4 border-l border-t" aria-hidden="true"></span>
        <span class="hero-corner right-4 top-4 border-r border-t" aria-hidden="true"></span>
        <span class="hero-corner bottom-4 left-4 border-b border-l" aria-hidden="true"></span>
        <span class="hero-corner bottom-4 right-4 border-b border-r" aria-hidden="true"></span>

        <div class="relative z-10 flex flex-1 flex-col justify-end px-6 pb-10 pt-30">
            <div data-reveal>
                <div class="flex items-center gap-3">
                    <span class="h-px w-7 bg-gold-500" aria-hidden="true"></span>
                    <p class="kicker">Youth Light Generation</p>
                </div>

                <div class="mt-7 flex items-center justify-between gap-4">
                    <p class="font-mono text-[9px] font-medium uppercase tracking-[0.28em] text-gold-200/75">
                        {{ config('event.date_label') }}
                    </p>
                    <p class="font-mono text-[7.5px] uppercase tracking-[0.22em] text-gold-200/40">Light</p>
                </div>

                <h1 id="hero-title" class="mt-3 font-display font-medium text-ivory" aria-label="Glory in the Manger">
                    <span class="gold-foil block text-[4.2rem] font-semibold uppercase leading-[0.84] tracking-[-0.02em]">Glory</span>
                    <span class="mt-1 flex items-center gap-3">
                        <span class="h-px w-8 bg-gold-500/45" aria-hidden="true"></span>
                        <span class="gold-foil font-display text-[2.15rem] font-normal italic lowercase leading-none tracking-[-0.01em]">in the</span>
                        <span class="h-px flex-1 bg-gold-500/20" aria-hidden="true"></span>
                    </span>
                    <span class="gold-foil mt-1 block text-[4.2rem] font-semibold uppercase leading-[0.84] tracking-[-0.02em]">Manger</span>
                </h1>

                {{-- A small gold swash, borrowed from the official flyer. --}}
                <svg class="mt-4 h-4 w-44 text-gold-400/65" viewBox="0 0 180 16" fill="none" stroke="currentColor" stroke-width="0.9" stroke-linecap="round" aria-hidden="true">
                    <path d="M2 8c18 0 28 5 46 5 14 0 22-8 40-8"/>
                    <path d="M178 8c-18 0-28 5-46 5-14 0-22-8-40-8"/>
                    <path d="M90 3l1.2 3.8L95 8l-3.8 1.2L90 13l-1.2-3.8L85 8l3.8-1.2Z" fill="currentColor" stroke="none"/>
                </svg>
            </div>

            <div class="mt-8 flex items-end justify-between gap-4 border-t border-gold-500/20 pt-5" data-reveal data-reveal-delay="100">
                <p class="max-w-[12rem] text-[9.5px] font-medium uppercase leading-5 tracking-[0.18em] text-ivory/55">
                    A Christmas premiere<br>for the King
                </p>
                <p class="text-right font-mono text-[8.5px] uppercase leading-5 tracking-[0.14em] text-gold-200/70">
                    19.12.26<br>{{ config('event.time_start') }}
                </p>
            </div>

            <div class="mt-7 space-y-2.5" data-reveal data-reveal-delay="160">
                <a href="#rsvp" class="btn-solid">
                    <span>RSVP Sekarang</span>
                    <span aria-hidden="true">→</span>
                </a>
                <a href="#details" class="btn-line">
                    <span>Lihat Detail</span>
                    <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Hollywood film strip divider --}}
    <div class="filmstrip" aria-hidden="true"></div>

    {{-- ================================================================
         LIVE COUNTDOWN — hitung mundur
    ================================================================= --}}
    <section
        id="countdown"
        class="border-b border-gold-500/20"
        aria-labelledby="countdown-title"
        x-data="countdown('{{ config('event.countdown_target') }}')"
    >
        <div class="flex items-center justify-between gap-3 px-6 py-4" data-reveal>
            <h2 id="countdown-title" class="kicker">Live Countdown</h2>
            <span class="font-mono text-[8px] uppercase tracking-[0.2em] text-gold-200/40">{{ config('event.date_short') }} // {{ config('event.time_start') }}</span>
        </div>

        <div class="grid grid-cols-4 divide-x divide-gold-500/15 border-t border-gold-500/10">
            <div class="px-2 py-5 text-center">
                <span class="count-number block font-display text-[2rem] font-medium text-ivory" x-text="days">00</span>
                <span class="mt-2 block font-mono text-[7px] uppercase tracking-[0.24em] text-gold-200/45">Days</span>
            </div>
            <div class="px-2 py-5 text-center">
                <span class="count-number block font-display text-[2rem] font-medium text-ivory" x-text="hours">00</span>
                <span class="mt-2 block font-mono text-[7px] uppercase tracking-[0.24em] text-gold-200/45">Hours</span>
            </div>
            <div class="px-2 py-5 text-center">
                <span class="count-number block font-display text-[2rem] font-medium text-ivory" x-text="minutes">00</span>
                <span class="mt-2 block font-mono text-[7px] uppercase tracking-[0.24em] text-gold-200/45">Minutes</span>
            </div>
            <div class="px-2 py-5 text-center">
                <span class="count-number block font-display text-[2rem] font-medium text-ivory" x-text="seconds">00</span>
                <span class="mt-2 block font-mono text-[7px] uppercase tracking-[0.24em] text-gold-200/45">Seconds</span>
            </div>
        </div>

        <p x-show="live" x-cloak class="px-6 py-3 text-center font-mono text-[8px] uppercase tracking-[0.2em] text-gold-200">
            Malam ini! Selamat datang.
        </p>
    </section>

    {{-- ================================================================
         THE INVITATION — undangan
    ================================================================= --}}
    <section id="invitation" class="border-b border-gold-500/20 px-6 py-20" aria-labelledby="invitation-title">
        <p class="kicker" data-reveal>01 — The Invitation</p>

        <h2 id="invitation-title" class="section-title mt-5 max-w-[19rem]" data-reveal>
            Heaven
            <span class="italic text-gold-300">came near.</span>
        </h2>

        <div class="mt-9 border-l border-gold-500/40 pl-5" data-reveal data-reveal-delay="80">
            <p class="lead-serif">
                Ia akan menjadi besar dan akan disebut Anak Allah Yang Mahatinggi.
            </p>

            <p class="body-copy mt-4 italic">
                Dan Tuhan Allah akan mengaruniakan kepada-Nya takhta Daud, bapa leluhur-Nya, dan Ia akan menjadi raja atas kaum keturunan Yakub sampai selama-lamanya dan Kerajaan-Nya tidak akan berkesudahan."
            </p>

          
        </div>
            <footer class="kicker mt-4">Lukas 1:32-33</footer>
        </blockquote>
    </section>

    {{-- Hollywood billing block --}}
    <div class="border-b border-gold-500/20 bg-velvet-900/30 px-6 py-4 text-center">
        <p class="font-mono text-[7px] uppercase tracking-[0.32em] text-gold-200/40">A Night Of</p>
        <p class="mt-1.5 font-display text-[12px] uppercase tracking-[0.18em] text-gold-200/75">
            Worship <span class="text-gold-500/60">·</span> Glory <span class="text-gold-500/60">·</span> Celebration <span class="text-gold-500/60">·</span> Wonder
        </p>
    </div>

    {{-- ================================================================
         WHEN & WHERE — waktu & tempat
    ================================================================= --}}
    <section id="details" class="border-b border-gold-500/20 px-6 py-20" aria-labelledby="details-title">
        <div class="flex items-start justify-between gap-4" data-reveal>
            <div>
                <p class="kicker">02 — The Details</p>
                <h2 id="details-title" class="section-title mt-5">Waktu &amp; Tempat</h2>
            </div>
            <span class="font-display text-[3.75rem] font-light leading-[0.7] text-gold-500/20" aria-hidden="true">19</span>
        </div>

        <dl class="mt-9" data-reveal data-reveal-delay="80">
            <div class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-4 border-t border-gold-500/15 py-4">
                <dt class="kicker pt-1">Tanggal</dt>
                <dd class="font-display text-[1.2rem] leading-snug text-ivory">
                    {{ config('event.date_label') }}
                    <span class="mt-1 block font-sans text-[9px] uppercase tracking-[0.16em] text-ivory/35">Youth Christmas 2026</span>
                </dd>
            </div>

            <div class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-4 border-t border-gold-500/15 py-4">
                <dt class="kicker pt-1">Waktu</dt>
                <dd class="font-display text-[1.2rem] leading-snug text-ivory">
                    {{ config('event.time_start') }} <span class="text-gold-500/70">—</span> {{ config('event.time_end') }}
                    <span class="mt-1 block font-sans text-[9px] uppercase tracking-[0.16em] text-ivory/35">Open Gate: 16.30 WIB</span>
                </dd>
            </div>

            <div class="grid grid-cols-[4.5rem_minmax(0,1fr)] gap-4 border-y border-gold-500/15 py-4">
                <dt class="kicker pt-1">Lokasi</dt>
                <dd class="font-display text-[1.2rem] leading-snug text-ivory">
                    {{ config('event.venue_name') }}
                    <span class="mt-1 block font-sans text-[10px] leading-4 tracking-[0.04em] text-ivory/40">{{ config('event.venue_address') }}</span>
                </dd>
            </div>
        </dl>

        <div class="mt-7 flex flex-wrap gap-x-6 gap-y-3" data-reveal data-reveal-delay="120">
            {{-- EDIT: replace maps_url in config/event.php with your venue's real map link. --}}
            <a id="maps-link" href="{{ config('event.maps_url') }}" target="_blank" rel="noopener noreferrer" class="text-link">
                <span>Buka Maps</span>
                <span aria-hidden="true">↗</span>
            </a>

            <a href="{{ $calendarUrl }}" target="_blank" rel="noopener noreferrer" class="text-link">
                <span>Tambah ke Kalender</span>
                <span aria-hidden="true">+</span>
            </a>
        </div>
    </section>

    {{-- ================================================================
         DRESS CODE — royal Hollywood attire
    ================================================================= --}}
    <section id="attire" class="border-b border-gold-500/20 px-6 py-20" aria-labelledby="attire-title" x-data="dressCode">
        <p class="kicker" data-reveal>03 — Dress Code</p>

        <h2 id="attire-title" class="section-title mt-5" data-reveal>Royal Hollywood Attire</h2>

        {{-- <p class="body-copy mt-4 max-w-[19rem]" data-reveal data-reveal-delay="60">
            Men: Blazer, Jas, Kemeja.
        </p>
        <p class="body-copy mt-4 max-w-[30rem]" data-reveal data-reveal-delay="60">
            Women: Dress. Choose your color — black, burgundy, or emerald.
        </p> --}}

        <div class="mt-8" data-reveal data-reveal-delay="100">
            {{-- Cowo / Cewe toggle --}}
            <div class="relative grid grid-cols-2 border border-ivory/15 p-1" role="group" aria-label="Pilih look">
                <span
                    class="pointer-events-none absolute inset-y-1 left-1 w-[calc(50%-0.25rem)] border border-ivory/25 bg-ivory/[0.07] transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
                    :class="look === 'Women' ? 'translate-x-full' : ''"
                    aria-hidden="true"
                ></span>

                <button
                    type="button"
                    @click="look = 'Men'"
                    :aria-pressed="look === 'Men'"
                    class="relative z-10 py-3 font-mono text-[9px] font-medium uppercase tracking-[0.24em] transition-colors duration-300"
                    :class="look === 'Men' ? 'text-ivory' : 'text-ivory/40 hover:text-ivory/75'"
                >
                    Men
                </button>

                <button
                    type="button"
                    @click="look = 'Women'"
                    :aria-pressed="look === 'Women'"
                    class="relative z-10 py-3 font-mono text-[9px] font-medium uppercase tracking-[0.24em] transition-colors duration-300"
                    :class="look === 'Women' ? 'text-ivory' : 'text-ivory/40 hover:text-ivory/75'"
                >
                    Women
                </button>
            </div>

            {{-- Color stage: hover or tap a chip below to change the mood. --}}
            <div
                class="look-stage mt-3 border border-ivory/15 transition-colors duration-700"
                style="background-color: #5c1322;"
                :style="{ backgroundColor: colors[color].hex }"
            >
                <div class="relative z-10 flex min-h-[14rem] flex-col justify-between p-5">
                    <div class="flex items-start justify-between gap-4">
                        <p class="font-mono text-[8px] font-medium uppercase tracking-[0.22em] text-ivory/55">The Look</p>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-[7px] uppercase tracking-[0.14em] text-ivory/35" x-text="colors[color].hex"></span>
                            <span class="border border-ivory/20 px-2 py-1 font-mono text-[7px] uppercase tracking-[0.18em] text-ivory/60" x-text="looks[look].label"></span>
                        </div>
                    </div>

                    <div class="flex items-end justify-between gap-4">
                        <div class="min-w-0" aria-live="polite">
                            <p class="font-display text-[2.6rem] font-medium leading-none text-ivory" x-text="colors[color].name"></p>
                            <p class="mt-3 max-w-[12.5rem] text-[11px] font-light leading-5 text-ivory/65" x-text="colors[color].note"></p>
                        </div>

                        {{-- Line-art garment watermarks, crossfading with the look. --}}
                        <div class="shrink-0 text-ivory/25" aria-hidden="true">
                            <svg x-show="look === 'Men'" x-transition.opacity.duration.500ms class="h-20 w-20" viewBox="0 0 96 96" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round">
                                <path d="M33 20 48 27l15-7 15 9-7 21-4-2v29H29V48l-4 2-7-21 15-9Z"/>
                                <path d="M33 20l8 12 7-5 7 5 8-12"/>
                                <path d="M41 32l7 8 7-8"/>
                                <circle cx="48" cy="57" r="1"/><circle cx="48" cy="66" r="1"/>
                            </svg>
                            <svg x-show="look === 'Women'" x-cloak x-transition.opacity.duration.500ms class="h-20 w-20" viewBox="0 0 96 96" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round">
                                <path d="M38 18h20l4 20-8 10 16 30H26l16-30-8-10 4-20Z"/>
                                <path d="M38 18c2 7 18 7 20 0"/>
                                <path d="M34 78h28"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Color chips --}}
            <div class="mt-3">
                <div class="flex items-center justify-between gap-4">
                    <p class="font-mono text-[8px] font-medium uppercase tracking-[0.22em] text-ivory/40">Pilih Warna</p>
                    <p class="font-mono text-[7px] uppercase tracking-[0.16em] text-ivory/25">Hover / tap</p>
                </div>

                <div class="mt-3 grid grid-cols-3 gap-2">
                    <template x-for="key in palette" :key="key">
                        <button
                            type="button"
                            @mouseenter="color = key"
                            @focus="color = key"
                            @click="color = key"
                            :aria-pressed="color === key"
                            class="group border p-2.5 text-left transition-all duration-300 hover:-translate-y-0.5"
                            :class="color === key ? 'border-ivory/50 bg-ivory/[0.06]' : 'border-ivory/15 hover:border-ivory/35'"
                        >
                            <span class="flex items-center justify-between gap-2">
                                <span class="block h-7 w-7 border border-ivory/15 transition-transform duration-300 group-hover:scale-110" :style="{ backgroundColor: colors[key].hex }"></span>
                                <span class="h-px w-4 bg-ivory/20 transition-all duration-300 group-hover:w-6 group-hover:bg-ivory/50" aria-hidden="true"></span>
                            </span>
                            <span
                                class="mt-2 block font-mono text-[7.5px] uppercase tracking-[0.14em] transition-colors duration-300"
                                :class="color === key ? 'text-ivory' : 'text-ivory/45 group-hover:text-ivory/80'"
                                x-text="colors[key].name"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Outfit pieces --}}
            <div class="mt-7">
                <div class="flex items-center justify-between gap-4 border-b border-ivory/15 pb-3">
                    <p class="font-mono text-[8px] font-medium uppercase tracking-[0.22em] text-ivory/40">The Pieces</p>
                    <p class="font-mono text-[7px] uppercase tracking-[0.16em] text-ivory/25" x-text="looks[look].label"></p>
                </div>

                <template x-for="(item, index) in looks[look].items" :key="look + '-' + item.name">
                    <div
                        class="look-row group flex items-center justify-between gap-4 border-b border-ivory/10 py-4 transition-colors duration-300 hover:bg-ivory/[0.03]"
                        :style="'animation-delay:' + (index * 60) + 'ms'"
                    >
                        <div class="flex min-w-0 items-baseline gap-3">
                            <span class="font-mono text-[8px] text-ivory/25" x-text="String(index + 1).padStart(2, '0')"></span>
                            <div class="min-w-0">
                                <p class="font-display text-[1.35rem] leading-tight text-ivory transition-transform duration-300 group-hover:translate-x-1" x-text="item.name"></p>
                                <p class="mt-0.5 text-[10px] font-light leading-4 text-ivory/40" x-text="item.note"></p>
                            </div>
                        </div>
                        <span class="h-px w-6 shrink-0 bg-ivory/20 transition-all duration-300 group-hover:w-10 group-hover:bg-ivory/60" aria-hidden="true"></span>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- ================================================================
         EVENING PROGRAMME — susunan acara
    ================================================================= --}}
    <section id="programme" class="border-b border-gold-500/20 px-6 py-20" aria-labelledby="programme-title">
        <p class="kicker" data-reveal>04 — The Programme</p>

        <h2 id="programme-title" class="section-title mt-5" data-reveal>
            The Night
            <span class="italic text-gold-300">unfolds.</span>
        </h2>

        <p class="body-copy mt-4 max-w-[19rem]" data-reveal data-reveal-delay="60">
            {{-- Empat bagian, satu malam. Ini urutannya. --}}
        </p>

        <ol class="mt-9">
            <li class="grid grid-cols-[2.25rem_minmax(0,1fr)] gap-4 border-t border-gold-500/15 py-5" data-reveal>
                <span class="font-display text-[1.05rem] leading-6 text-gold-500" aria-hidden="true">I.</span>
                <div>
                    <h3 class="font-display text-[1.25rem] leading-tight text-ivory">Opening &amp; Ice Breaking</h3>
                    <p class="mt-1.5 text-[11.5px] font-light leading-5 text-ivory/50">
                        Datang dengan outfit terbaik, dan nikmati ice breaking untuk kenalan dengan teman baru.
                    </p>
                </div>
            </li>

            <li class="grid grid-cols-[2.25rem_minmax(0,1fr)] gap-4 border-t border-gold-500/15 py-5" data-reveal data-reveal-delay="40">
                <span class="font-display text-[1.05rem] leading-6 text-gold-500" aria-hidden="true">II.</span>
                <div>
                    <h3 class="font-display text-[1.25rem] leading-tight text-ivory">Praise-Worship &amp; Firman Tuhan</h3>
                    <p class="mt-1.5 text-[11.5px] font-light leading-5 text-ivory/50">
                        Pujian dan penyembahan untuk Sang Raja, diikuti dengan Firman Tuhan.
                    </p>
                </div>
            </li>

            <li class="grid grid-cols-[2.25rem_minmax(0,1fr)] gap-4 border-t border-gold-500/15 py-5" data-reveal data-reveal-delay="80">
                <span class="font-display text-[1.05rem] leading-6 text-gold-500" aria-hidden="true">III.</span>
                <div>
                    <h3 class="font-display text-[1.25rem] leading-tight text-ivory">Christmas Party</h3>
                    <p class="mt-1.5 text-[11.5px] font-light leading-5 text-ivory/50">
                        Perayaan Natal bersama dan bermain games seru.
                    </p>
                </div>
            </li>

            <li class="grid grid-cols-[2.25rem_minmax(0,1fr)] gap-4 border-y border-gold-500/15 py-5" data-reveal data-reveal-delay="120">
                <span class="font-display text-[1.05rem] leading-6 text-gold-500" aria-hidden="true">IV.</span>
                <div>
                    <h3 class="font-display text-[1.25rem] leading-tight text-ivory">Dinner &amp; Fellowship</h3>
                    <p class="mt-1.5 text-[11.5px] font-light leading-5 text-ivory/50">
                        Makan malam, ngobrol, dan nikmati malam sebelum pulang.
                    </p>
                </div>
            </li>
        </ol>
    </section>

    {{-- ================================================================
         RSVP — simple, standard confirmation
    ================================================================= --}}
    <section id="rsvp" class="border-b border-gold-500/20 px-6 py-20" aria-labelledby="rsvp-title">
        <p class="kicker" data-reveal>05 — RSVP</p>

        <h2 id="rsvp-title" class="section-title mt-5" data-reveal>Reserve Your Seat</h2>

        <p class="body-copy mt-4 max-w-[19rem]" data-reveal data-reveal-delay="60">
            Konfirmasi sebelum {{ config('event.rsvp_deadline') }}, biar kursimu kami siapkan.
        </p>

        <div class="mt-9" data-reveal data-reveal-delay="100">
            @if ($rsvp)
                {{-- Standard (no-JS) success state: the receipt is rendered server-side. --}}
                <div class="mb-4 flex items-center gap-2">
                    <span class="h-2 w-2 border border-gold-500/40 bg-royal-emerald"></span>
                    <span class="font-mono text-[8px] uppercase tracking-[0.24em] text-gold-200/80">RSVP Diterima</span>
                </div>

                {!! $passHtml !!}

                <p class="mt-4 text-[10px] font-light leading-5 text-ivory/40">
                    Saved
                </p>

                <a href="{{ route('christmas.index') }}#rsvp" class="btn-line mt-4">
                    <span>Isi untuk tamu lain</span>
                    <span aria-hidden="true">→</span>
                </a>
            @else
                {{-- AJAX RSVP form. Falls back to a normal POST if JavaScript is off. --}}
                <div x-data="rsvpForm({{ $oldGuestCount }}, '{{ $oldAttendance }}')">
                    <div x-show="!submitted">
                        <form x-ref="form" method="POST" action="{{ route('rsvp.store') }}" @submit.prevent="submit">
                            @csrf

                            <div class="space-y-5">
                                <div>
                                    <label for="full_name" class="field-label">Nama Lengkap</label>
                                    <input
                                        id="full_name"
                                        name="full_name"
                                        type="text"
                                        value="{{ old('full_name') }}"
                                        placeholder="mis. Alexandra Grace"
                                        autocomplete="name"
                                        required
                                        class="field-input @error('full_name') has-error @enderror"
                                        :class="{ 'has-error': errorFor('full_name') }"
                                    >
                                    <p class="error-text" x-show="errorFor('full_name')" x-cloak x-text="errorFor('full_name')"></p>
                                    @error('full_name')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="whatsapp" class="field-label">Nomor WhatsApp</label>
                                    <input
                                        id="whatsapp"
                                        name="whatsapp"
                                        type="tel"
                                        value="{{ old('whatsapp') }}"
                                        placeholder="+62 812 3456 7890"
                                        autocomplete="tel"
                                        inputmode="tel"
                                        required
                                        class="field-input @error('whatsapp') has-error @enderror"
                                        :class="{ 'has-error': errorFor('whatsapp') }"
                                    >
                                    <p class="error-text" x-show="errorFor('whatsapp')" x-cloak x-text="errorFor('whatsapp')"></p>
                                    @error('whatsapp')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </div>

                                <fieldset>
                                    <legend class="field-label">Kamu Datang?</legend>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <label class="choice" :class="{ 'is-selected': attendance === 'yes' }">
                                            <input type="radio" name="attendance" value="yes" class="sr-only" x-model="attendance" @checked(old('attendance', 'yes') === 'yes')>
                                            <span class="choice-mark" aria-hidden="true">
                                                <span class="h-1.5 w-1.5 bg-velvet-950" x-show="attendance === 'yes'" x-cloak></span>
                                            </span>
                                            <span class="min-w-0">
                                                <span class="block font-display text-[1rem] leading-tight text-ivory">Iya, datang</span>
                                                <span class="mt-1 block font-mono text-[7px] uppercase tracking-[0.16em] text-gold-200/45">Terkonfirmasi</span>
                                            </span>
                                        </label>

                                        <label class="choice" :class="{ 'is-selected': attendance === 'maybe' }">
                                            <input type="radio" name="attendance" value="maybe" class="sr-only" x-model="attendance" @checked(old('attendance') === 'maybe')>
                                            <span class="choice-mark" aria-hidden="true">
                                                <span class="h-1.5 w-1.5 bg-velvet-950" x-show="attendance === 'maybe'" x-cloak></span>
                                            </span>
                                            <span class="min-w-0">
                                                <span class="block font-display text-[1rem] leading-tight text-ivory">Mungkin</span>
                                                <span class="mt-1 block font-mono text-[7px] uppercase tracking-[0.16em] text-gold-200/45">Simpan kursi</span>
                                            </span>
                                        </label>
                                    </div>
                                    <p class="error-text" x-show="errorFor('attendance')" x-cloak x-text="errorFor('attendance')"></p>
                                    @error('attendance')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </fieldset>

                                <div>
                                    <span class="field-label">Bawa Teman?</span>
                                    <div class="flex items-center gap-2.5">
                                        <button type="button" class="stepper-btn" @click="decrement" :disabled="guests <= 0" aria-label="Hapus satu tamu">−</button>
                                        <input
                                            id="guest_count"
                                            name="guest_count"
                                            type="number"
                                            min="0"
                                            max="10"
                                            value="{{ $oldGuestCount }}"
                                            x-model.number="guests"
                                            class="field-input h-11 w-16 px-0 py-0 text-center font-mono text-base"
                                            :class="{ 'has-error': errorFor('guest_count') }"
                                            inputmode="numeric"
                                            aria-label="Jumlah tamu"
                                        >
                                        <button type="button" class="stepper-btn" @click="increment" :disabled="guests >= 10" aria-label="Tambah satu tamu">+</button>
                                        <span class="ml-1 text-[9px] font-light leading-4 text-ivory/35">Belum termasuk kamu<br>Maks. 10 orang</span>
                                    </div>
                                    <p class="error-text" x-show="errorFor('guest_count')" x-cloak x-text="errorFor('guest_count')"></p>
                                    @error('guest_count')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn-solid mt-6" :disabled="submitting">
                                <span class="flex items-center gap-2">
                                    <template x-if="submitting">
                                        <span class="spinner" aria-hidden="true"></span>
                                    </template>
                                    <span x-text="submitting ? 'Mengirim…' : 'Kirim RSVP'">Kirim RSVP</span>
                                </span>
                                <span aria-hidden="true">→</span>
                            </button>

                            <div x-show="message" x-cloak class="mt-4 border border-red-400/30 bg-red-500/5 px-4 py-3" role="alert">
                                <span class="font-mono text-[10px] leading-5 text-red-200/90" x-text="message"></span>
                            </div>

                            <p class="mt-4 font-mono text-[8px] uppercase leading-4 tracking-[0.12em] text-ivory/40">
                                Datamu aman. Cuma dipakai untuk acara ini.
                            </p>
                        </form>
                    </div>

                    {{-- AJAX success: replace the form with a simple confirmation receipt. --}}
                    <div x-show="submitted" x-cloak class="relative">
                        <div class="mb-4 flex items-center gap-2">
                            <span class="h-2 w-2 border border-gold-500/40 bg-royal-emerald"></span>
                            <span class="font-mono text-[8px] uppercase tracking-[0.24em] text-gold-200/80">RSVP Diterima</span>
                        </div>

                        <div x-html="passHtml"></div>

                        <p class="mt-4 text-[10px] font-light leading-5 text-ivory/40">
                            Screenshot halaman ini sebagai bukti.
                        </p>

                        <button type="button" class="btn-line mt-4" @click="resetForm">
                            <span>Isi untuk tamu lain</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Christmas garland divider --}}
    <div class="border-t border-gold-500/15 bg-velvet-900/20 px-6 py-5" aria-hidden="true">
        <svg class="garland" viewBox="0 0 360 24" preserveAspectRatio="none" fill="none">
            <defs>
                <pattern id="pine-sprig" width="24" height="24" patternUnits="userSpaceOnUse">
                    <path d="M0 12h24" stroke="rgba(159, 216, 192, 0.2)" stroke-width="1"/>
                    <path d="M12 12l-5 5M12 12l5 5M12 12l-6-5M12 12l6-5M12 12l-2 6M12 12l2 6" stroke="rgba(159, 216, 192, 0.24)" stroke-width="0.75" stroke-linecap="round"/>
                </pattern>
            </defs>
            <rect width="360" height="24" fill="url(#pine-sprig)"/>
            <g fill="#CFA04C">
                <circle cx="24" cy="12" r="1.1"/><circle cx="72" cy="12" r="1.1"/>
                <circle cx="120" cy="12" r="1.1"/><circle cx="168" cy="12" r="1.1"/>
                <circle cx="216" cy="12" r="1.1"/><circle cx="264" cy="12" r="1.1"/>
                <circle cx="312" cy="12" r="1.1"/><circle cx="348" cy="12" r="1.1"/>
            </g>
            <g fill="#D9485C">
                <circle cx="36" cy="12" r="1.7"/><circle cx="60" cy="12" r="2"/>
                <circle cx="108" cy="12" r="1.7"/><circle cx="132" cy="12" r="2"/>
                <circle cx="180" cy="12" r="1.7"/><circle cx="204" cy="12" r="2"/>
                <circle cx="252" cy="12" r="1.7"/><circle cx="276" cy="12" r="2"/>
                <circle cx="324" cy="12" r="1.7"/>
            </g>
            <path d="M180 1.5l1.3 5.2L186.5 8l-5.2 1.3L180 14.5l-1.3-5.2L173.5 8l5.2-1.3Z" fill="#CFA04C" opacity=".85"/>
        </svg>
    </div>

    {{-- ================================================================
         FOOTER — a quiet colophon
    ================================================================= --}}
    <footer class="px-6 pb-[calc(3rem+env(safe-area-inset-bottom))] pt-12">
        <p class="font-display text-[2rem] font-medium leading-[1.05] text-ivory">Glory in the Manger</p>
        <p class="kicker mt-2">Youth Light Generation · Christmas 2026</p>

        <p class="mt-6 max-w-[17rem] font-display text-[1.05rem] italic leading-6 text-ivory/45">
            “Mari datang dan lihatlah Dia.”
        </p>

        <div class="mt-7 border-y border-gold-500/15 py-4">
            <p class="kicker">Info &amp; RSVP</p>
            <div class="mt-3 flex flex-col gap-2.5">
                @foreach (config('event.contacts', []) as $contact)
                    <a
                        href="https://wa.me/{{ $contact['number'] }}?text={{ rawurlencode(config('event.whatsapp_message')) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center justify-between gap-3 font-mono text-[9px] uppercase tracking-[0.16em] text-ivory/55 transition-colors hover:text-gold-200"
                    >
                        <span>{{ $contact['name'] }}</span>
                        <span class="text-gold-200/70 transition-colors group-hover:text-ivory">{{ $contact['label'] }} ↗</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
            <a href="{{ config('event.instagram_url') }}" target="_blank" rel="noopener noreferrer" class="text-link" aria-label="Instagram {{ config('event.instagram_handle') }}">
                <span>Instagram</span>
                <span aria-hidden="true">↗</span>
            </a>

            <a href="#top" class="text-link">
                <span>Ke Atas</span>
                <span aria-hidden="true">↑</span>
            </a>
        </div>

        <p class="mt-8 font-mono text-[7px] uppercase tracking-[0.2em] text-gold-200/30">
            Merry Christmas  ·  19.12.26
        </p>

        <div class="mt-4 flex items-center justify-between gap-4 border-t border-gold-500/15 pt-5 font-mono text-[7.5px] uppercase tracking-[0.16em] text-ivory/45">
            <span>© 2026 Youth Light Generation</span>
        </div>
    </footer>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            /**
             * Live countdown to 19 December 2026, 17:00 WIB.
             * The target comes from config/event.php via x-data.
             */
            Alpine.data('countdown', (targetIso) => ({
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',
                live: false,
                timer: null,
                target: 0,

                init() {
                    this.target = new Date(targetIso).getTime();
                    this.tick();
                    this.timer = window.setInterval(() => this.tick(), 1000);
                },

                tick() {
                    const distance = this.target - Date.now();
                    const remaining = Math.max(0, distance);
                    const pad = (value) => String(value).padStart(2, '0');

                    this.live = distance <= 0;
                    this.days = pad(Math.floor(remaining / 86400000));
                    this.hours = pad(Math.floor((remaining / 3600000) % 24));
                    this.minutes = pad(Math.floor((remaining / 60000) % 60));
                    this.seconds = pad(Math.floor((remaining / 1000) % 60));
                },

                destroy() {
                    if (this.timer) {
                        window.clearInterval(this.timer);
                    }
                },
            }));

            /** Interactive dress-code lookbook. */
            Alpine.data('dressCode', () => ({
                look: 'Men',
                color: 'burgundy',
                palette: ['hitam', 'burgundy', 'emerald'],
                colors: {
                    hitam: {
                        name: 'Hitam',
                        hex: '#0B0B0C',
                        note: 'Classic',
                    },
                    burgundy: {
                        name: 'Burgundy',
                        hex: '#5C1322',
                        note: 'Wine / Maroon',
                    },
                    emerald: {
                        name: 'Emerald',
                        hex: '#0C4430',
                        note: 'Fancy Green. Christmas vibe.',
                    },
                },
                looks: {
                    Men: {
                        label: 'Men',
                        items: [
                            { name: 'Blazer', note: 'Rapi, siluet bersih.' },
                            { name: 'Jas', note: 'Klasik Hollywood.' },
                            { name: 'Kemeja', note: 'Clean, tanpa perlu ramai.' },
                        ],
                    },
                    Women: {
                        label: 'Women',
                        items: [
                            { name: 'Dress', note: 'Panjang atau midi, sesuai kenyamanan.' },
                        ],
                    },
                },
            }));

            /** AJAX RSVP flow with a graceful server-side fallback. */
            Alpine.data('rsvpForm', (initialGuests = 0, initialAttendance = 'yes') => ({
                submitting: false,
                submitted: false,
                passHtml: '',
                message: '',
                errors: {},
                attendance: ['yes', 'maybe'].includes(initialAttendance) ? initialAttendance : 'yes',
                guests: Math.min(10, Math.max(0, Number(initialGuests) || 0)),

                submit() {
                    this.submitting = true;
                    this.errors = {};
                    this.message = '';

                    fetch(this.$refs.form.action, {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: new FormData(this.$refs.form),
                    })
                        .then(async (response) => {
                            const data = await response.json().catch(() => ({}));

                            if (response.status === 422) {
                                this.errors = data.errors || {};
                                this.message = data.message || 'Cek lagi kolom yang ditandai.';
                                return;
                            }

                            if (!response.ok) {
                                this.message = data.message || 'Ada masalah. Coba lagi.';
                                return;
                            }

                            this.passHtml = data.pass;
                            this.submitted = true;

                            this.$nextTick(() => {
                                window.setTimeout(() => {
                                    document.getElementById('vip-pass')?.scrollIntoView({
                                        behavior: 'smooth',
                                        block: 'center',
                                    });
                                }, 60);
                            });
                        })
                        .catch(() => {
                            this.message = 'Koneksi bermasalah. Coba lagi.';
                        })
                        .finally(() => {
                            this.submitting = false;
                        });
                },

                errorFor(field) {
                    return this.errors[field] ? this.errors[field][0] : '';
                },

                increment() {
                    this.guests = Math.min(10, Number(this.guests || 0) + 1);
                },

                decrement() {
                    this.guests = Math.max(0, Number(this.guests || 0) - 1);
                },

                resetForm() {
                    this.$refs.form?.reset();

                    this.submitted = false;
                    this.passHtml = '';
                    this.errors = {};
                    this.message = '';
                    this.attendance = 'yes';
                    this.guests = 0;

                    this.$nextTick(() => {
                        document.getElementById('rsvp')?.scrollIntoView({ behavior: 'smooth' });
                    });
                },
            }));
        });
    </script>
@endpush
