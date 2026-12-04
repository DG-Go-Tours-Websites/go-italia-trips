@props(['light' => true])
@php
    // goitaliatrips.com badge: one translucent pill with the Google logo, five stars, "Excellent • 182+ reviews". Switched on and filled in Admin > Site settings.
    $on = ($site['google_rating_enabled'] ?? '0') === '1';
    $r = is_numeric($site['google_rating'] ?? null) ? (float) $site['google_rating'] : 0;
    $count = (int) ($site['google_reviews_count'] ?? 0);
    $url = trim($site['google_reviews_url'] ?? '');
@endphp
@if($on && $r >= 1 && $r <= 5)
    @php $tag = $url ? 'a' : 'div'; @endphp
    <{{ $tag }} @if($url) href="{{ $url }}" target="_blank" rel="noopener" @endif
        @unless($url) role="img" @endunless {{ $attributes->merge(['class' => 'inline-flex flex-wrap items-center justify-center gap-x-6 gap-y-1 rounded-3xl px-6 py-2.5 backdrop-blur-[5px] sm:rounded-full sm:px-10 '.($light ? 'bg-white/20 text-white' : 'bg-brand-navy/10 text-brand-navy')]) }}
        aria-label="Rated {{ rtrim(rtrim(number_format($r, 1), '0'), '.') }} out of 5 on Google{{ $count ? ', '.$count.'+ reviews' : '' }}">
        <span class="flex items-center gap-5" aria-hidden="true">
            <img src="{{ asset('images/it/google-logo.png') }}" alt="" width="364" height="126" class="h-8 w-auto">
            <img src="{{ asset('images/it/google-stars.png') }}" alt="" width="117" height="20" class="h-4 w-auto">
        </span>
        <span class="text-base font-semibold" aria-hidden="true">Excellent @if($count)&bull; {{ $count }}+ reviews @endif</span>
    </{{ $tag }}>
@endif
