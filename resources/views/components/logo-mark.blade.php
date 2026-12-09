{{-- Go Italia Trips logo (Colosseum + wordmark). $light = white version for dark backgrounds. --}}
@props(['light' => true])
<img src="{{ asset('images/logo/'.($light ? 'logo-white.webp' : 'logo-color.webp')) }}" alt="Go Italia Trips" width="{{ $light ? 975 : 780 }}" height="{{ $light ? 256 : 205 }}" {{ $attributes->merge(['class' => 'h-12 w-auto shrink-0']) }}>
