{{--
    Simple RSVP confirmation receipt.
    Reused for AJAX submissions (returned as HTML) and standard redirects.
--}}
<div id="vip-pass" class="receipt">
    <div class="px-5 pb-5 pt-6">
        <div class="flex items-baseline justify-between gap-3">
            <p class="kicker">Nama Tamu</p>
            <span class="font-mono text-[9px] tracking-[0.04em] text-gold-200/60">#{{ $rsvp->passNumber() }}</span>
        </div>

        <h3 class="mt-2 break-words font-display text-[1.9rem] font-medium leading-[1.05] text-ivory">
            {{ $rsvp->full_name }}
        </h3>

        <div class="mt-3 flex items-center gap-2">
            <span class="h-2 w-2 shrink-0 border border-gold-500/40 bg-royal-emerald" aria-hidden="true"></span>
            <span class="font-mono text-[8px] uppercase tracking-[0.22em] text-gold-200/80">
                @if ($rsvp->isConfirmed())
                    Terkonfirmasi
                @else
                    Masih Tentatif
                @endif
            </span>
        </div>

        <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-4 border-t border-gold-500/15 pt-4">
            <div>
                <dt class="kicker">Tanggal</dt>
                <dd class="mt-1.5 font-display text-[1.05rem] leading-tight text-ivory">{{ config('event.date_short') }}</dd>
            </div>

            <div>
                <dt class="kicker">Waktu</dt>
                <dd class="mt-1.5 font-display text-[1.05rem] leading-tight text-ivory">{{ config('event.time_start') }}</dd>
            </div>

            <div class="col-span-2 border-t border-gold-500/10 pt-4">
                <dt class="kicker">Lokasi</dt>
                <dd class="mt-1.5 break-words font-display text-[1.05rem] leading-tight text-ivory">
                    {{ config('event.venue_name') }}
                    <span class="mt-1 block font-sans text-[9px] font-light leading-4 tracking-[0.04em] text-ivory/35">{{ config('event.venue_address') }}</span>
                </dd>
            </div>

            <div class="col-span-2 border-t border-gold-500/10 pt-4">
                <dt class="kicker">Jumlah Tamu</dt>
                <dd class="mt-1.5 font-display text-[1.05rem] leading-tight text-ivory">
                    {{ $rsvp->guest_count }} tamu
                </dd>
            </div>
        </dl>
    </div>

    <div class="flex items-center justify-between gap-3 border-t border-gold-500/15 px-5 py-3 font-mono text-[7px] uppercase leading-4 tracking-[0.14em] text-gold-200/40">
        <span>Thank You</span>
        <span>Sampai jumpa di hari natal !!!</span>
    </div>
</div>
