@props([])

<div {{ $attributes->merge(['class' => 'flex items-center justify-center gap-2.5']) }} aria-hidden="true">
    <span class="h-px w-10 bg-gradient-to-r from-transparent to-gold-500/70"></span>
    <span class="relative h-2 w-2 rotate-45 border border-gold-500/80">
        <span class="absolute inset-[2px] bg-gold-400/80"></span>
    </span>
    <span class="h-px w-10 bg-gradient-to-l from-transparent to-gold-500/70"></span>
</div>
