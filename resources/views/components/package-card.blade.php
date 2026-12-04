@props(['package', 'level' => 3, 'compact' => false, 'badges' => false, 'booked' => false, 'listing' => true, 'inclusions' => null])
@php
    // goitaliatrips.com shows several wordings of the inclusions: the home page uses the tour type's list (Admin > Tour types),
    // the city / traveler type / tour type listings use this one, and each ads landing page passes its own (:inclusions).
    $listingInclusions = [
        'self-drive' => ['Rental Car Included', '3–4 Star Hotels', 'Explore at Your Pace', 'Curated Activity'],
        'chauffeur-driven' => ['Chauffeur-Guided', 'Exclusive Tours', '3-4 Star Hotels', 'Curated Activity'],
        'coach-tours' => ['Coach-Guided', '3-4 Star Hotels', 'Exclusive Tours', 'Curated Activity'],
    ];
    $included = $inclusions ?? ($listing ? ($listingInclusions[$package->tourType->slug] ?? null) : null) ?? array_filter(preg_split('/\R/', (string) $package->tourType->inclusions));
@endphp
<article class="flex h-full flex-col bg-white text-left shadow-card">
    <a href="{{ $package->url() }}" class="relative block aspect-[17/12] overflow-hidden bg-brand-custard" tabindex="-1" aria-hidden="true">
        <x-picture :path="$package->coverPath()" sizes="(min-width: 1024px) 24rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover"/>
        @if($badges)<x-package-badges :package="$package" :booked="$booked"/>@endif
        @if($package->is_sample)<span class="absolute left-3 top-3 rounded-full bg-brand-gold px-2.5 py-1 text-xs font-extrabold text-brand-navy">SAMPLE</span>@endif
    </a>
    <div class="flex flex-1 flex-col p-4">
        <h{{ $level }} class="flex-1 !font-sans !text-base !font-normal leading-snug text-brand-navy"><a href="{{ $package->url() }}" class="hover:underline">{{ $package->title }}</a></h{{ $level }}>
        <p class="mt-3 text-xs">({{ $package->nights + 1 }} Days / {{ $package->nights }} Nights Tour)</p>
        @if($package->review_count)<p class="mt-2 flex items-center gap-2 text-xs"><img src="{{ asset('images/it/star-icons.webp') }}" alt="5 stars" width="83" height="14" loading="lazy">{{ $package->review_count }} reviews</p>@endif
        <p class="mt-6 flex items-baseline justify-between gap-3">
            @unless($compact)<s class="text-sm text-black/50">@if($package->hasSale())${{ number_format((float) $package->price_was) }}/pp @endif</s>@endunless
            @if($package->price_from)<span class="text-brand-navy">From <strong class="text-xl">${{ number_format((float) $package->price_from) }}/pp</strong></span>@else<span class="text-brand-navy">Price on request</span>@endif
        </p>
        @unless($compact)
            @if($included)
                <p class="mt-5 text-sm font-bold text-brand-navy">Package Inclusions:</p>
                <ul class="mt-2 grid grid-cols-2 gap-2 text-xs">
                    @foreach($included as $inc)<li class="flex items-center gap-1.5"><span class="grid size-3.5 shrink-0 place-items-center bg-brand-gold text-white" aria-hidden="true"><x-icon name="check" class="h-2.5 w-2.5"/></span>{{ $inc }}</li>@endforeach
                </ul>
            @endif
        @endunless
        <a href="{{ $package->url() }}" class="mt-4 text-xs font-bold text-brand-navy">More Info &rarr;</a>
        <x-button class="mt-3 w-full" data-title="Get a quote" data-subtitle="{{ $package->title }}"
                  @click="$store.modal.show({form:'package_quote', packageId: {{ $package->id }}, ...$el.dataset})">Get a Quote</x-button>
    </div>
</article>
