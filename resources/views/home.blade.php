@extends('layouts.app')

{{-- Home page: a section-by-section copy of goitaliatrips.com. Photos are the it-*.jpg seed images. --}}
@section('flush_footer', '1')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/it/hero.webp') }}" fetchpriority="high">
@endpush

@section('content')
@php
    $m = fn (string $stem) => \App\Models\Media::byStem($stem);
    $byType = $packages->groupBy(fn ($p) => $p->tourType->slug);
    $types = $tourTypes->keyBy('slug');
    $typeIcon = ['self-drive' => 'car', 'coach-tours' => 'bus', 'chauffeur-driven' => 'steering'];
@endphp

{{-- 1. HERO --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark pt-28 text-center text-white sm:pt-36 lg:min-h-[940px] lg:pt-[170px]" aria-labelledby="hero-title">
    <img src="{{ asset('images/it/hero.webp') }}" alt="" width="1920" height="1080" fetchpriority="high" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-[#183448]/30" aria-hidden="true"></div>
    <div class="container-x">
        <ul class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 font-ui text-xs uppercase tracking-wide">
            @foreach([['pin', '214 Italy Locations'], ['bus', '149 Private Tours'], ['users', '12 Professional Guides']] as [$ic, $t])
                <li class="flex items-center gap-1.5 {{ $loop->last ? '' : 'sm:border-r sm:border-white/50 sm:pr-4' }}"><x-icon :name="$ic" class="h-4 w-4"/>{{ $t }}</li>
            @endforeach
        </ul>
        <h1 id="hero-title" class="mt-9 !font-sans text-3xl !font-bold uppercase sm:text-[2.75rem]">Find the Best Value Vacation
            <span class="mx-auto mt-3 block w-fit rounded-md bg-brand-red px-4 py-1.5 text-2xl sm:text-4xl">Trip to Italy</span></h1>
        <p class="mx-auto mt-6 max-w-xl text-lg font-semibold leading-snug sm:text-[1.375rem]">Complete The Survey Below For<br>Exclusive Access To Our Top Package Deals</p>
        <div class="quiz-light mx-auto mt-6 max-w-[676px] text-left"><x-hero-quiz/></div>
        <p class="mt-9 font-bold uppercase text-2xl sm:text-[1.6875rem]">Compare 100s of Packages Now</p>
        <x-google-rating class="mt-4 justify-center"/>
    </div>
    {{-- scrolling tour names --}}
    <div class="marquee mt-16 pb-14" aria-hidden="true">
        <div class="marquee-track gap-8 pr-8 text-xl font-bold" style="animation-duration: 50s">
            @foreach([1, 2] as $dup)
                @foreach($packages->take(8) as $p)<span class="flex items-center gap-8 whitespace-nowrap">{{ $p->title }}<span class="size-3 rounded-full bg-white"></span></span>@endforeach
            @endforeach
        </div>
    </div>
</section>

{{-- 2. FOUR PROMISES --}}
@include('partials.sections.how')

@include('partials.it.intro')

{{-- 4. SAVINGS BANNER (offer copied from the source site: confirm before launch) --}}
<section class="pb-16 lg:pb-24" aria-labelledby="offer-title">
    <div class="container-x">
        <div class="grid overflow-hidden rounded-xl bg-[#06360b] text-white lg:grid-cols-[626px_1fr] lg:min-h-[320px]">
            <div class="relative"><img src="{{ asset('images/it/offer.png') }}" alt="Italian harbour town" width="552" height="274" loading="lazy" class="h-full w-full object-cover object-right">
                <img src="{{ asset('images/it/offer-badge.png') }}" alt="Get $1000 off" width="165" height="165" loading="lazy" class="absolute right-0 top-1/2 size-28 -translate-y-1/2 lg:size-40"></div>
            <div class="p-8 lg:py-14 lg:pl-14 lg:pr-12">
                <h2 id="offer-title" class="it-h2 text-brand-cream">Limited-Time Italy Tour Savings</h2>
                <p class="mt-5 max-w-[660px] !font-sans !font-normal text-lg leading-snug">Save up to €1,000 on selected 2027 Italy tours when you reserve by February 20th. Secure outstanding value on a personalized Italian journey—self-drive, guided, or coach—designed around how you want to travel.</p>
                <button type="button" class="btn mt-8 min-w-72 bg-white !text-xl !font-bold text-brand-navy hover:bg-brand-gold" @click="$store.modal.show()">Get Offer Now!</button>
            </div>
        </div>
    </div>
</section>

{{-- 5. CHOOSE A CATEGORY --}}
<section class="bg-[#f5f5f5] py-16 lg:pb-28 lg:pt-32" aria-labelledby="cat-title">
    <div class="container-x">
        <h2 id="cat-title" class="it-h2 text-center text-brand-navy">Choose A Category</h2>
        <div class="mt-14 grid gap-8 lg:mt-20 lg:grid-cols-3 lg:gap-[30px]">
            @foreach(['self-drive' => 'Self Drive Tips', 'coach-tours' => 'Coach Tours', 'chauffeur-driven' => 'Chauffeur Driven'] as $slug => $title)
                @continue(! isset($types[$slug]))
                @php $t = $types[$slug]; @endphp
                <article class="flex flex-col rounded-xl bg-white shadow-card lg:min-h-[742px]">
                    <div class="relative">
                        <img src="{{ asset('images/it/cat-'.$slug.'.webp') }}" alt="{{ $t->name }} in Italy" width="1344" height="768" loading="lazy" class="aspect-[443/220] w-full rounded-t-xl object-cover">
                        <img src="{{ asset('images/it/icon-cat-'.$slug.'.png') }}" alt="" width="114" height="114" loading="lazy" class="absolute -bottom-11 right-6 size-[7rem] rounded-full">
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="!font-sans !text-2xl !font-bold text-brand-navy">{{ $title }}</h3>
                        <p class="mt-2 flex items-center gap-2 !font-sans !font-normal text-lg text-brand-navy"><x-icon name="document" class="h-4 w-4"/>Custom Built Itinerary</p>
                        <div class="it-text mt-5 flex-1 border-t border-black/20 pt-6 text-base font-light leading-normal">{!! $t->description !!}</div>
                        <a href="{{ route('tours.show', $t->slug) }}" class="mt-6 self-start border-b-2 border-brand-navy pb-4 text-base font-bold text-brand-navy">Explore {{ $t->name }}</a>
                        <button type="button" class="btn btn-primary mt-6 w-full !text-xl" data-title="Get a quote: {{ $t->name }}" data-prefill="Interested in: {{ $t->name }} tours."
                                @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
                        <button type="button" class="btn mt-4 w-full bg-brand-gold !text-xl text-brand-navy hover:bg-brand-gold-dark" data-title="Ask us a question" data-subtitle="{{ $t->name }} tours" data-prefill="Question about {{ $t->name }} tours: "
                                @click="$store.modal.show({form:'package_question', ...$el.dataset})">Ask Us A Question</button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. WHY CHOOSE --}}
@include('partials.sections.why')

{{-- 7. PACKAGE ROWS: side photo + two cards with round arrows, alternating sides --}}
<section class="py-16 lg:py-24" aria-labelledby="loved-title">
    <div class="container-x">
        <h2 id="loved-title" class="it-h2 text-black">Our Most Loved All-Inclusive Tours</h2>
        <p class="mt-6 max-w-[780px] !font-sans !font-normal text-lg leading-snug">From carefully selected accommodations to meals, transfers, and immersive experiences, these guest-favorite tours are designed to deliver seamless comfort and truly rewarding journeys across Italy.</p>
        @foreach([['self-drive', 'Self-Drive Tours Packages', 'Enjoy Freedom & Flexibility'], ['chauffeur-driven', 'Chauffeur Driven Packages', 'Enjoy Comfort & Luxury'], ['coach-tours', 'Coach Tours Packages', 'Relax & Explore with Others']] as [$slug, $title, $sub])
            @php $list = $byType[$slug] ?? collect(); $flip = $loop->iteration === 2; @endphp
            @continue($list->isEmpty() || ! isset($types[$slug]))
            <div class="mt-14 grid gap-8 lg:{{ $loop->first ? 'mt-16' : 'mt-48' }} {{ $flip ? 'lg:grid-cols-[1fr_460px]' : 'lg:grid-cols-[460px_1fr]' }}">
                <a href="{{ route('tours.show', $slug) }}" class="relative isolate flex min-h-96 flex-col justify-end overflow-hidden p-6 text-center text-white lg:min-h-[770px] {{ $flip ? 'lg:order-2' : '' }}">
                    <img src="{{ asset('images/it/side-'.$slug.'.webp') }}" alt="" width="1344" height="768" loading="lazy" class="absolute inset-0 -z-20 h-full w-full object-cover">
                    <span class="absolute inset-0 -z-10 bg-black/50" aria-hidden="true"></span>
                    <img src="{{ asset('images/it/icon-side-'.$slug.'.png') }}" alt="" loading="lazy" class="mx-auto h-[4.5rem] w-auto brightness-0 invert">
                    <h3 class="mx-auto mt-4 max-w-80 !font-sans !text-[2.5rem] !font-medium leading-[1.1]">{{ $title }}</h3>
                    <p class="mt-6 pb-6 !font-sans !font-normal text-xl">{{ $sub }}</p>
                </a>
                <div class="relative min-w-0" x-data="{ i: 0, n: 1, step() { const t = this.$refs.t; return t.children.length > 1 ? t.children[1].offsetLeft - t.children[0].offsetLeft : t.clientWidth },
                        measure() { const t = this.$refs.t; this.n = Math.max(1, Math.round((t.scrollWidth - t.clientWidth) / this.step()) + 1); this.i = Math.round(t.scrollLeft / this.step()) },
                        go(k) { this.$refs.t.scrollTo({ left: ((k + this.n) % this.n) * this.step(), behavior: 'smooth' }) } }" x-init="$nextTick(() => measure())" @resize.window.debounce="measure()">
                    <div x-ref="t" @scroll.passive.debounce.80ms="measure()" data-drag-scroll class="relative flex snap-x snap-mandatory gap-[30px] overflow-x-auto px-1 pb-6 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        @foreach($list as $package)
                            <article class="flex w-[85%] shrink-0 snap-start flex-col bg-white shadow-card sm:w-[calc((100%-30px)/2)]">
                                <a href="{{ $package->url() }}" class="block aspect-[4/3] overflow-hidden" tabindex="-1" aria-hidden="true"><x-picture :path="$package->coverPath()" sizes="(min-width: 1024px) 28rem, 85vw" class="h-full w-full object-cover"/></a>
                                <div class="flex flex-1 flex-col p-5">
                                    <h3 class="min-h-[3.5rem] !font-sans !text-[1.3125rem] !font-bold leading-snug text-brand-navy"><a href="{{ $package->url() }}">{{ $package->title }}</a></h3>
                                    <p class="mt-6 !font-sans !font-normal text-base">({{ $package->nights + 1 }} Days / {{ $package->nights }} Nights Tour)</p>
                                    <p class="mt-5 flex items-baseline justify-between gap-3 !font-sans !font-normal">
                                        <s class="text-lg text-black/60">@if($package->hasSale())${{ number_format((float) $package->price_was) }}/pp @endif</s>
                                        @if($package->price_from)<span class="text-lg text-brand-navy">From <strong class="text-[1.625rem]">${{ number_format((float) $package->price_from) }}/pp</strong></span>@endif
                                    </p>
                                    <p class="mt-5 !font-sans text-base font-bold text-brand-navy">Package Inclusions:</p>
                                    <ul class="it-text mt-4 grid grid-cols-2 gap-3 text-sm font-light">
                                        @foreach(array_filter(preg_split('/\R/', (string) $types[$slug]->inclusions)) as $inc)<li class="flex items-center gap-1.5"><span class="grid size-4 place-items-center bg-brand-gold text-white" aria-hidden="true"><x-icon name="check" class="h-3 w-3"/></span>{{ $inc }}</li>@endforeach
                                    </ul>
                                    <a href="{{ $package->url() }}" class="mt-7 text-base font-bold text-brand-navy">More Info &rarr;</a>
                                    <button type="button" class="btn btn-primary mt-5 w-full !text-xl" data-title="Get a quote" data-subtitle="{{ $package->title }}"
                                            @click="$store.modal.show({form:'package_quote', packageId: {{ $package->id }}, ...$el.dataset})">Get a Quote</button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    @foreach([[-1, 'Previous', 'left-0 -translate-x-1/2 rotate-180'], [1, 'Next', 'right-0 translate-x-1/2']] as [$dir, $label, $pos])
                        <button type="button" class="absolute top-[11.5rem] z-10 grid size-12 place-items-center rounded-full bg-[#183448]/75 text-white {{ $pos }}" aria-label="{{ $label }} {{ strtolower($title) }}" @click="go(i + ({{ $dir }}))">
                            <span class="grid size-8 place-items-center rounded-full border-2 border-white"><x-icon name="arrow-right" class="h-4 w-4"/></span>
                        </button>
                    @endforeach
                    <div class="mt-3 flex justify-center gap-3" aria-hidden="true">
                        <template x-for="k in n" :key="k"><button type="button" tabindex="-1" class="h-1.5 w-14 max-w-[8%]" :class="i === k - 1 ? 'bg-brand-gold' : 'bg-brand-gold/20'" @click="go(k - 1)"></button></template>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 8. COUNTERS --}}
@include('partials.sections.banner')

@include('partials.it.reviews')

{{-- 10. GALLERY --}}
<section class="py-16 text-center lg:py-28" aria-labelledby="gal-title">
    <div class="container-x">
        <h2 id="gal-title" class="!font-sans !text-4xl !font-extrabold text-brand-navy-soft lg:!text-[3.125rem]">Gallery</h2>
        <p class="mx-auto mt-5 max-w-[780px] !font-sans !font-normal text-lg leading-snug">Step into the beauty of Italy through our gallery. Each image captures stunning landscapes, rich culture, iconic cities, and the unforgettable moments that define an Italian journey.</p>
        <ul class="mt-20 grid auto-rows-[270px] gap-5 sm:grid-flow-col sm:grid-cols-3 sm:grid-rows-[270px_270px_270px] sm:auto-rows-auto">
            @foreach([['rome', 'Rome', ''], ['venice', 'Venice', 'sm:row-span-2'], ['florence', 'Florence', 'sm:row-span-2'], ['amalfi', 'Amalfi Coast', ''], ['tuscany', 'Tuscany', ''], ['como', 'Lake Como', 'sm:row-span-2']] as [$stem, $label, $span])
                <li class="group relative overflow-hidden {{ $span }}">
                    @if($img = $m('it-site-'.$stem))<x-picture :path="$img->path" sizes="(min-width: 640px) 33vw, 100vw" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-5 text-left text-2xl text-white">{{ $label }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 11. PAYMENTS --}}
@include('partials.it.payments')

{{-- 12. PARTNERS --}}
@include('partials.sections.partners', ['bg' => 'bg-brand-navy-dark'])

@include('partials.it.guide')

@include('partials.it.cta')

@endsection
