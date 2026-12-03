@extends('layouts.app')

{{-- Home page: a section-by-section copy of goitaliatrips.com. Photos are the it-*.jpg seed images. --}}
@section('flush_footer', '1')

@push('head')
    @php $preload = \App\Models\Media::byStem('it-site-venice'); @endphp
    @if($preload)<link rel="preload" as="image" href="{{ $preload->url(1280) }}" imagesrcset="{{ $preload->srcset() }}" imagesizes="100vw" fetchpriority="high">@endif
@endpush

@section('content')
@php
    $m = fn (string $stem) => \App\Models\Media::byStem($stem);
    $byType = $packages->groupBy(fn ($p) => $p->tourType->slug);
    $types = $tourTypes->keyBy('slug');
    $typeIcon = ['self-drive' => 'car', 'coach-tours' => 'bus', 'chauffeur-driven' => 'steering'];
@endphp

{{-- 1. HERO --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark pt-28 text-center text-white sm:pt-36" aria-labelledby="hero-title">
    @if($img = $m('it-site-venice'))<x-picture :path="$img->path" priority sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-black/35" aria-hidden="true"></div>
    <div class="container-x">
        <ul class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 font-ui text-xs uppercase tracking-wide">
            @foreach([['pin', '214 Italy Locations'], ['bus', '149 Private Tours'], ['users', '12 Professional Guides']] as [$ic, $t])
                <li class="flex items-center gap-1.5 {{ $loop->last ? '' : 'sm:border-r sm:border-white/50 sm:pr-4' }}"><x-icon :name="$ic" class="h-4 w-4"/>{{ $t }}</li>
            @endforeach
        </ul>
        <h1 id="hero-title" class="mt-4 !font-sans text-3xl !font-black uppercase sm:text-[2.75rem]">Find the Best Value Vacation
            <span class="mx-auto mt-3 block w-fit rounded-md bg-brand-red px-4 py-1.5 text-2xl sm:text-4xl">Trip to Italy</span></h1>
        <p class="mx-auto mt-4 max-w-xl text-lg font-bold leading-snug sm:text-xl">Complete The Survey Below For<br>Exclusive Access To Our Top Package Deals</p>
        <div class="quiz-light mx-auto mt-5 max-w-2xl text-left"><x-hero-quiz/></div>
        <p class="mt-8 text-xl font-bold uppercase sm:text-2xl">Compare 100s of Packages Now</p>
        <x-google-rating class="mt-4 justify-center"/>
    </div>
    {{-- scrolling tour names --}}
    <div class="marquee mt-8 pb-6" aria-hidden="true">
        <div class="marquee-track gap-8 pr-8 text-base font-bold" style="animation-duration: 50s">
            @foreach([1, 2] as $dup)
                @foreach($packages->take(8) as $p)<span class="flex items-center gap-8 whitespace-nowrap">{{ $p->title }}<span class="size-3 rounded-full bg-white"></span></span>@endforeach
            @endforeach
        </div>
    </div>
</section>

{{-- 2. FOUR PROMISES --}}
<section class="bg-brand-cream py-14 sm:py-20" aria-label="Why travel with us">
    <ul class="container-x grid gap-10 text-center sm:grid-cols-2 lg:grid-cols-4">
        @foreach([['pizza', 'Authentic & Local Experience', 'Handcrafted Italian journeys designed by locals — real places, real food, real Italy.'],
            ['car', 'Flexibility, Freedom & Best Value', 'Italy your way: flexible, expertly curated trips that deliver exceptional value without unnecessary extras.'],
            ['glass', 'Food, Culture & Immersion', 'More than sightseeing — taste, drive, and live Italy through immersive local experiences.'],
            ['clock', 'Stress-Free Planning', 'Every detail planned for you, from routes to stays, so you can simply enjoy Italy at its finest.']] as [$ic, $t, $d])
            <li>
                <span class="mx-auto grid size-24 place-items-center rounded-full bg-brand-red text-white" aria-hidden="true"><x-icon :name="$ic" class="h-11 w-11"/></span>
                <h2 class="mt-5 !font-sans !text-lg !font-bold text-black">{{ $t }}</h2>
                <p class="mx-auto mt-3 max-w-60 text-sm">{{ $d }}</p>
            </li>
        @endforeach
    </ul>
</section>

{{-- 3. INTRO --}}
<section class="py-16 sm:py-24" aria-labelledby="intro-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2">
        @if($img = $m('it-site-hero'))<x-picture :path="$img->path" sizes="(min-width: 1024px) 50vw, 100vw" class="aspect-[10/9] w-full object-cover"/>@endif
        <div>
            <h2 id="intro-title" class="!font-sans !font-bold text-brand-navy">Italy Getaways, Vacation Packages & Tours</h2>
            <div class="mt-6 space-y-4">
                <p>Go Italia Trips is an Italy-founded and locally run travel company creating personalized journeys across Italy. From affordable escapes to premium experiences, every trip is tailored to your style, interests, and budget.</p>
                <p><a href="{{ route('team') }}" class="text-brand-red">Our team of Italian locals</a> brings deep knowledge of Italy’s culture, history, and hidden gems, combining iconic sights with authentic experiences beyond the usual tourist routes.</p>
                <p>Travel seamlessly from the Alps to the southern coast with carefully planned routes, accommodations, and experiences—no unnecessary detours, hidden costs, or rigid schedules.</p>
                <p>Perfect for solo travelers, couples, families, and groups, we create tailored Italian adventures that make exploring Italy easy, authentic, and unforgettable.</p>
            </div>
            <x-button class="mt-8" @click="$store.modal.show()">Get Quote Now!</x-button>
        </div>
    </div>
</section>

{{-- 4. SAVINGS BANNER (offer copied from the source site: confirm before launch) --}}
<section class="pb-16" aria-labelledby="offer-title">
    <div class="container-x">
        <div class="grid overflow-hidden rounded-lg bg-brand-navy-dark text-white lg:grid-cols-2">
            <div class="relative min-h-64">
                @if($img = $m('it-site-amalfi'))<x-picture :path="$img->path" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                <span class="absolute right-4 top-1/2 grid size-32 -translate-y-1/2 place-items-center rounded-full border-4 border-dashed border-white/70 bg-brand-red text-center text-xl font-extrabold leading-tight">GET<br>$1000<br>OFF</span>
            </div>
            <div class="p-8 sm:p-12">
                <h2 id="offer-title" class="!font-sans !font-bold text-white">Limited-Time Italy Tour Savings</h2>
                <p class="mt-4 font-semibold">Save up to €1,000 on selected 2027 Italy tours when you reserve by February 20th. Secure outstanding value on a personalized Italian journey—self-drive, guided, or coach—designed around how you want to travel.</p>
                <button type="button" class="btn mt-6 min-w-52 bg-white text-brand-navy hover:bg-brand-gold" @click="$store.modal.show()">Get Offer Now!</button>
            </div>
        </div>
    </div>
</section>

{{-- 5. CHOOSE A CATEGORY --}}
<section class="bg-[#f5f5f5] py-16 sm:py-24" aria-labelledby="cat-title">
    <div class="container-x">
        <h2 id="cat-title" class="text-center !font-sans !font-bold text-brand-navy">Choose A Category</h2>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach(['self-drive' => 'Self Drive Tips', 'coach-tours' => 'Coach Tours', 'chauffeur-driven' => 'Chauffeur Driven'] as $slug => $title)
                @continue(! isset($types[$slug]))
                @php $t = $types[$slug]; @endphp
                <article class="flex flex-col rounded-lg bg-white shadow-card">
                    <div class="relative">
                        @if($t->image)<x-picture :path="$t->image" sizes="(min-width: 1024px) 30vw, 100vw" class="aspect-[16/9] w-full rounded-t-lg object-cover"/>@endif
                        <span class="absolute -bottom-8 right-5 grid size-20 place-items-center rounded-full border-4 border-white bg-brand-gold text-white" aria-hidden="true"><x-icon :name="$typeIcon[$slug]" class="h-9 w-9"/></span>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="!font-sans !text-xl !font-bold text-brand-navy">{{ $title }}</h3>
                        <p class="mt-1 text-sm text-brand-navy">Custom Built Itinerary</p>
                        <div class="mt-4 flex-1 border-t border-black/10 pt-4 text-sm">{!! $t->description !!}</div>
                        <a href="{{ route('tours.show', $t->slug) }}" class="mt-4 self-start border-b-2 border-brand-navy pb-1 text-sm font-bold text-brand-navy">More Info</a>
                        <x-button class="mt-5 w-full" data-title="Get a quote: {{ $t->name }}" data-prefill="Interested in: {{ $t->name }} tours."
                                  @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</x-button>
                        <button type="button" class="btn mt-3 w-full bg-brand-gold text-brand-navy-dark hover:bg-brand-gold-dark" data-title="Ask us a question" data-subtitle="{{ $t->name }} tours" data-prefill="Question about {{ $t->name }} tours: "
                                @click="$store.modal.show({form:'package_question', ...$el.dataset})">Ask Us A Question</button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. WHY CHOOSE --}}
<section class="bg-brand-navy-dark py-16 text-center text-white sm:py-24" aria-labelledby="why-title">
    <div class="container-x">
        <h2 id="why-title" class="!font-sans !font-bold text-white">Why Choose Go Italia Trips?</h2>
        <ul class="mt-14 flex flex-wrap justify-center gap-y-12">
            @foreach([['7', 'Curated Journeys', 'Every tour is thoughtfully designed to showcase Italy’s highlights and lesser-known gems, creating well-balanced itineraries that combine iconic sights with authentic local experiences.'],
                ['6', 'Local Insights', 'Our Italian experts share genuine cultural knowledge, local tips, and regional insights that help you experience Italy beyond the typical tourist perspective.'],
                ['5', 'Tailored For You', 'Each itinerary is customized to match your travel style, pace, and preferences, whether you choose a self-drive adventure, guided tour, private journey, or coach experience.'],
                ['4', 'Exceptional Value', 'We offer affordable, mid-range, and premium tour options that deliver outstanding value while maintaining quality, comfort, and carefully selected experiences.'],
                ['1', 'Hassle-Free Travel', 'From accommodations and transportation to routes and activities, every detail is organized in advance to ensure a smooth, stress-free travel experience.'],
                ['2', 'Memories That Last', 'Explore Italy’s diverse landscapes, historic cities, and cultural treasures while creating meaningful moments you’ll remember long after your journey ends.'],
                ['3', '24/7 Support', 'Our dedicated team is available around the clock to assist you before and during your trip, providing confidence and peace of mind throughout your travels.']] as [$icon, $t, $d])
                <li class="w-full px-4 sm:w-1/2 lg:w-1/4">
                    <img src="{{ asset('images/why/icon-'.$icon.'.png') }}" alt="" width="64" height="64" loading="lazy" class="mx-auto h-16 w-16 object-contain opacity-80">
                    <h3 class="mt-5 !font-sans !text-lg !font-bold">{{ $t }}</h3>
                    <p class="mx-auto mt-3 max-w-64 text-sm text-white/75">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 7. PACKAGE ROWS: side photo + card carousel, alternating sides --}}
<section class="py-16 sm:py-24" aria-labelledby="loved-title">
    <div class="container-x">
        <h2 id="loved-title" class="!font-sans !font-bold text-black">Our Most Loved All-Inclusive Tours</h2>
        <p class="mt-4 max-w-2xl">From carefully selected accommodations to meals, transfers, and immersive experiences, these guest-favorite tours are designed to deliver seamless comfort and truly rewarding journeys across Italy.</p>
        @foreach([['self-drive', 'Self-Drive Tours Packages', 'Enjoy Freedom & Flexibility'], ['chauffeur-driven', 'Chauffeur Driven Packages', 'Enjoy Comfort & Luxury'], ['coach-tours', 'Coach Tours Packages', 'Relax & Explore with Others']] as [$slug, $title, $sub])
            @php $list = $byType[$slug] ?? collect(); $flip = $loop->iteration === 2; @endphp
            @continue($list->isEmpty() || ! isset($types[$slug]))
            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                <a href="{{ route('tours.show', $slug) }}" class="relative isolate flex min-h-80 flex-col justify-end overflow-hidden p-6 text-center text-white {{ $flip ? 'lg:order-2' : '' }}">
                    @if($types[$slug]->image)<x-picture :path="$types[$slug]->image" sizes="(min-width: 1024px) 30vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
                    <span class="absolute inset-0 -z-10 bg-black/45" aria-hidden="true"></span>
                    <x-icon :name="$typeIcon[$slug]" class="mx-auto h-12 w-12"/>
                    <h3 class="mt-3 !font-sans !text-2xl !font-medium">{{ $title }}</h3>
                    <p class="mt-3">{{ $sub }}</p>
                </a>
                <div class="min-w-0 lg:col-span-2">
                    <div class="relative flex snap-x snap-mandatory gap-6 overflow-x-auto pb-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-carousel="all" data-drag-scroll>
                        @foreach($list as $package)
                            <article class="flex w-[85%] shrink-0 snap-start flex-col bg-white shadow-card sm:w-[calc((100%-1.5rem)/2)]">
                                <a href="{{ $package->url() }}" class="block aspect-[4/3] overflow-hidden" tabindex="-1" aria-hidden="true"><x-picture :path="$package->coverPath()" sizes="(min-width: 1024px) 28rem, 85vw" class="h-full w-full object-cover"/></a>
                                <div class="flex flex-1 flex-col p-4">
                                    <h3 class="flex-1 !font-sans !text-base !font-bold text-brand-navy"><a href="{{ $package->url() }}">{{ $package->title }}</a></h3>
                                    <p class="mt-4 text-xs">({{ $package->nights + 1 }} Days / {{ $package->nights }} Nights Tour)</p>
                                    <p class="mt-3 flex items-baseline justify-between gap-3">
                                        <s class="text-sm text-black/50">@if($package->hasSale())${{ number_format((float) $package->price_was) }}/pp @endif</s>
                                        @if($package->price_from)<span class="text-sm text-brand-navy">From <strong class="text-xl">${{ number_format((float) $package->price_from) }}/pp</strong></span>@endif
                                    </p>
                                    <p class="mt-4 text-sm font-bold text-brand-navy">Package Inclusions:</p>
                                    <ul class="mt-2 grid grid-cols-2 gap-2 text-xs">
                                        @foreach(array_filter(preg_split('/\R/', (string) $types[$slug]->inclusions)) as $inc)<li class="flex items-center gap-1.5"><span class="grid size-3.5 place-items-center bg-brand-gold text-white" aria-hidden="true"><x-icon name="check" class="h-2.5 w-2.5"/></span>{{ $inc }}</li>@endforeach
                                    </ul>
                                    <a href="{{ $package->url() }}" class="mt-4 text-sm font-bold text-brand-navy">More Info &rarr;</a>
                                    <x-button class="mt-3 w-full" data-title="Get a quote" data-subtitle="{{ $package->title }}"
                                              @click="$store.modal.show({form:'package_quote', packageId: {{ $package->id }}, ...$el.dataset})">Get a Quote</x-button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 8. COUNTERS (figures as published on the source site: confirm) --}}
<section class="relative isolate overflow-hidden py-20 text-center text-white" aria-labelledby="adv-title">
    @if($img = $m('it-site-como'))<x-picture :path="$img->path" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/60" aria-hidden="true"></div>
    <div class="container-x">
        <h2 id="adv-title" class="mx-auto max-w-2xl !font-sans !text-3xl !font-normal text-white">Embark on Your Next Adventure – Book Your Dream Tour Today!</h2>
        <dl class="mx-auto mt-10 grid max-w-2xl grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach([[214, 'Italy Locations'], [149, 'Private Tours'], [12, 'Personal Advisors'], [7, 'Days Support']] as [$n, $l])
                <div class="flex flex-col-reverse rounded-lg border border-white px-2 py-5"><dt class="mt-2 text-xs uppercase">{{ $l }}</dt><dd class="text-4xl font-bold" data-count-to="{{ $n }}">{{ $n }}</dd></div>
            @endforeach
        </dl>
        <x-button class="mt-8 min-w-60" @click="$store.modal.show()">Get Quote Now!</x-button>
    </div>
</section>

{{-- 9. REVIEWS: only testimonials switched on in the admin are shown --}}
@if($testimonials->isNotEmpty())
<section class="bg-[#f5f5f5] py-16 text-center sm:py-24" aria-labelledby="rev-title">
    <div class="container-x">
        <h2 id="rev-title" class="mx-auto max-w-xl !font-sans !font-normal text-brand-navy-soft">What Travelers Are Saying About Our Tours</h2>
        <ul class="mt-12 grid gap-8 md:grid-cols-3">
            @foreach($testimonials->take(3) as $r)<li><p class="font-bold text-brand-navy">{{ $r->name }}</p><p class="mt-4 text-sm">&ldquo;{{ $r->quote }}&rdquo;</p></li>@endforeach
        </ul>
    </div>
</section>
@endif

{{-- 10. GALLERY --}}
<section class="py-16 text-center sm:py-24" aria-labelledby="gal-title">
    <div class="container-x">
        <h2 id="gal-title" class="!font-sans !font-extrabold text-brand-navy-soft">Gallery</h2>
        <p class="mx-auto mt-4 max-w-2xl">Step into the beauty of Italy through our gallery. Each image captures stunning landscapes, rich culture, iconic cities, and the unforgettable moments that define an Italian journey.</p>
        <ul class="mt-10 grid auto-rows-[13rem] gap-3 sm:grid-cols-3">
            @foreach([['rome', 'Rome', ''], ['florence', 'Florence', 'sm:row-span-2'], ['tuscany', 'Tuscany', ''], ['venice', 'Venice', 'sm:row-span-2'], ['como', 'Lake Como', 'sm:row-span-2'], ['amalfi', 'Amalfi Coast', '']] as [$stem, $label, $span])
                <li class="group relative overflow-hidden {{ $span }}">
                    @if($img = $m('it-site-'.$stem))<x-picture :path="$img->path" sizes="(min-width: 640px) 33vw, 100vw" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-left text-lg text-white">{{ $label }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 11. PAYMENTS --}}
<section class="bg-[#f5f5f5] py-16 sm:py-24" aria-labelledby="pay-title">
    <div class="container-x">
        <h2 id="pay-title" class="mx-auto max-w-xl text-center text-black">Stress-Free Payments with Our Simple Online Booking System</h2>
        <p class="mx-auto mt-4 max-w-2xl text-center">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
        <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([['No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.', 'document'], ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.', 'shield'],
                ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.', 'check'], ['Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.', 'adjust']] as [$t, $d, $ic])
                <li class="rounded-md border border-brand-navy bg-white p-6 text-brand-navy transition hover:bg-brand-navy hover:text-white">
                    <span class="grid size-12 place-items-center rounded-full border border-current" aria-hidden="true"><x-icon :name="$ic" class="h-6 w-6"/></span>
                    <h3 class="mt-8 !font-sans !text-base !font-bold">{{ $t }}</h3>
                    <p class="mt-3 text-sm">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 12. PARTNERS --}}
@include('partials.sections.partners', ['bg' => 'bg-brand-navy-dark'])

{{-- 13. TRAVEL GUIDE --}}
@if($posts->isNotEmpty())
<section class="py-16 sm:py-24" aria-labelledby="guide-title">
    <div class="container-x">
        <h2 id="guide-title" class="text-center !font-sans !font-normal uppercase text-brand-navy">Explore Our Travel Guide</h2>
        <ul class="mx-auto mt-10 grid max-w-5xl gap-6 md:grid-cols-3">
            @foreach($posts->take(3) as $post)
                <li class="flex flex-col bg-white shadow-card">
                    @if($post->image)<x-picture :path="$post->image" sizes="(min-width: 768px) 20rem, 100vw" class="aspect-[3/2] w-full object-cover"/>@endif
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs uppercase text-brand-navy">{{ $post->category }} &middot; {{ $post->published_at?->format('F j, Y') }}</p>
                        <h3 class="mt-3 flex-1 !font-sans !text-base !font-bold text-brand-navy">{{ $post->title }}</h3>
                        <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 text-sm font-bold uppercase text-brand-navy">Read More &rarr;</a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- 14. CALL TO ACTION --}}
<section class="bg-brand-cream py-14 text-center text-brand-navy" aria-labelledby="cta-title">
    <div class="container-x">
        <h2 id="cta-title" class="!font-sans !text-lg !font-normal">Request your custom quote today and start planning your dream trip!</h2>
        <x-button class="mt-6" @click="$store.modal.show()">REQUEST A QUOTE</x-button>
        @if(!empty($site['phone']))
            <p class="mt-6">Consult with our Travel Specialists at</p>
            <a href="tel:{{ $site['phone'] }}" class="mt-3 inline-flex items-center gap-3 text-3xl"><x-icon name="phone" class="h-7 w-7"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>
        @endif
    </div>
</section>
@endsection
