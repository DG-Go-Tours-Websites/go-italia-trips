{{-- Go Italia Trips logo (Colosseum + wordmark). $light = white version for dark backgrounds. --}}
@props(['light' => true])
<img src="{{ asset('images/logo/'.($light ? 'logo-white.webp' : 'logo-color.png')) }}" alt="Go Italia Trips" width="975" height="256" {{ $attributes->merge(['class' => 'h-12 w-auto shrink-0']) }}>
