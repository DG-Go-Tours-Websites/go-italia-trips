@extends('layouts.app')
@section('flush_footer', '1')

@section('content')
@php $hero = fn (string $stem) => \App\Models\Media::byStem($stem)?->path; @endphp
@include('partials.page-header', ['quiz' => true, 'title' => request()->routeIs('team') ? 'Enjoy a Secured Vacation' : $page->title, 'heroImage' => $hero(request()->routeIs('team') ? 'it-hero-contact' : 'it-hero-about'),
    'highlight' => request()->routeIs('team') ? 'Trip to Italy' : null, 'lead' => request()->routeIs('team') ? null : 'We’re here to make your Italy journey smooth, inspiring, and truly unforgettable.', 'crumbs' => [['Home', route('home')], [$page->title, null]]])
@if(request()->routeIs('about'))
    @include('partials.sections.how')
    <section class="py-14 sm:py-20" aria-labelledby="about-title">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2">
            <div class="grid grid-cols-2 gap-1">
                @foreach([1, 2, 3, 4] as $n)@if($hero('it-about-'.$n))<x-picture :path="$hero('it-about-'.$n)" sizes="20rem" class="aspect-[4/5] w-full object-cover even:mb-8"/>@endif @endforeach
            </div>
            <div>
                <h2 id="about-title" class="!font-sans !font-bold text-brand-navy">Our Story,<br>Your Adventure</h2>
                <div class="prose-ggt mt-5 text-sm">{!! \Illuminate\Support\Str::before($page->content, '<h2>') !!}</div>
            </div>
        </div>
        {{-- What Sets Us Apart (copied from goitaliatrips.com/about-us/) --}}
        <div class="mt-16 bg-brand-navy-dark py-14 text-white">
            <div class="container-x">
                <h2 class="text-center !font-sans !text-3xl !font-bold text-white">What Sets Us Apart</h2>
                <ul class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach([['Custom-Tailored Adventures', 'Personalized Italy tours designed around your travel style, pace, and preferences.'],
                        ['Stress-Free Travel', 'Every detail is planned in advance, allowing you to relax and enjoy Italy with ease.'],
                        ['A Personal Touch', 'Every traveler is unique, and we tailor each trip to fit your needs.']] as [$t, $d])
                        <li class="flex flex-col rounded-lg border border-white/20 bg-white/5 p-6 text-center">
                            <h3 class="!font-sans !text-xl !font-bold text-brand-gold">{{ $t }}</h3>
                            <p class="mt-3 flex-1 text-sm">{{ $d }}</p>
                            <button type="button" class="btn btn-primary mt-6 self-center" @click="$store.modal.show()">Get a Quote</button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="container-x mt-16 grid items-center gap-10 lg:grid-cols-2">
            <div>
                <h2 class="!font-sans !text-2xl !font-bold text-brand-navy">Our Story</h2>
                <div class="prose-ggt mt-4 text-sm">{!! \Illuminate\Support\Str::after($page->content, '</h2>') !!}</div>
            </div>
            @if($hero('it-about-story') ?: $hero('it-site-story'))<x-picture :path="$hero('it-about-story') ?: $hero('it-site-story')" sizes="(min-width: 1024px) 40rem, 100vw" class="aspect-[16/9] w-full object-cover shadow-[12px_12px_0_var(--color-brand-navy)]"/>@endif
        </div>
    </section>
    @include('partials.sections.why')
    @include('partials.it.reviews')
    @include('partials.sections.banner')
    @include('partials.it.payments')
    @include('partials.sections.partners', ['newsletter' => false])
    @include('partials.it.guide')
    @include('partials.it.cta')
@elseif(request()->routeIs('team'))
    <h2 class="sr-only">The people behind your trip</h2>
    @if($members->isNotEmpty())
    <section class="py-14 sm:py-20" aria-label="Team members" x-data="{ open: null }" @keydown.escape.window="open = null" x-effect="document.body.classList.toggle('overflow-hidden', open !== null)">
        <div class="container-x">
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($members as $m)
                    <li class="group card flex flex-col overflow-hidden text-center transition duration-500 hover:-translate-y-1.5 hover:shadow-xl">
                        <button type="button" class="flex h-full w-full flex-col text-center" @click="open = {{ $m->id }}" aria-haspopup="dialog" aria-label="View profile: {{ $m->name }}">
                        <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-brand-navy to-brand-navy-dark">
                            @if($m->image)
                                <x-picture :path="$m->image" sizes="(min-width: 1024px) 28rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover object-top transition duration-[1200ms] ease-out group-hover:scale-105"/>
                            @else
                                <span class="grid h-full w-full place-items-center text-brand-gold/70" aria-hidden="true"><x-icon name="users" class="h-20 w-20"/></span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-4 text-left">
                            <h3 class="!font-sans !text-base !font-bold uppercase text-brand-navy">{{ $m->name }}</h3>
                            <span class="sr-only">{{ $m->role }}</span>
                            @if($m->bio)<p class="mt-2 line-clamp-3 flex-1 text-xs">{{ $m->bio }}</p>@endif
                            <span class="mt-4 flex items-center justify-between">
                                <span class="grid size-7 place-items-center rounded-full bg-brand-navy text-sm font-bold text-white" aria-hidden="true">f</span>
                                <span class="btn btn-primary btn-sm">See More</span>
                            </span>
                        </div>
                        </button>
                    </li>
                @endforeach
            </ul>
            <p class="mt-12 text-center"><x-button @click="$store.modal.show()">Get a Free Quote</x-button></p>
        </div>

        {{-- Profile pop-ups --}}
        @foreach($members as $m)
            <div x-show="open === {{ $m->id }}" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-brand-navy-dark/80 p-4 backdrop-blur-sm" @click.self="open = null"
                 role="dialog" aria-modal="true" aria-labelledby="member-{{ $m->id }}-name">
                <div class="relative grid max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl sm:grid-cols-[0.8fr_1.2fr]" @click.stop>
                    <button type="button" class="absolute right-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white/90 text-brand-navy shadow hover:bg-brand-gold" @click="open = null" aria-label="Close profile"><x-icon name="x" class="h-5 w-5"/></button>
                    <div class="relative min-h-56 bg-gradient-to-br from-brand-navy to-brand-navy-dark sm:min-h-full">
                        @if($m->image)
                            <x-picture :path="$m->image" sizes="(min-width: 640px) 20rem, 92vw" class="absolute inset-0 h-full w-full object-cover object-top"/>
                        @else
                            <span class="absolute inset-0 grid place-items-center text-brand-gold/70" aria-hidden="true"><x-icon name="users" class="h-24 w-24"/></span>
                        @endif
                    </div>
                    <div class="p-6 sm:p-8">
                        <p class="eyebrow text-brand-red-dark">Meet the team</p>
                        <h3 id="member-{{ $m->id }}-name" class="mt-3 text-2xl sm:text-3xl">{{ $m->name }}</h3>
                        @if($m->role)<p class="mt-1 text-xs font-bold uppercase tracking-[0.16em] text-brand-red-dark">{{ $m->role }}</p>@endif
                        <span class="flag-rule" aria-hidden="true"></span>
                        <div class="mt-5 space-y-3 text-ink-soft">
                            @foreach(preg_split('/\R{2,}/', trim((string) ($m->profile ?: $m->bio))) as $para)@if($para !== '')<p>{{ $para }}</p>@endif @endforeach
                        </div>
                        <button type="button" class="btn btn-primary mt-7" data-title="Ask {{ $m->name }}" data-prefill="I would like to speak to {{ $m->name }}."
                                @click="open = null; $store.modal.show({form:'package_question', ...$el.dataset})">Ask {{ \Illuminate\Support\Str::before($m->name, ' ') }} a question</button>
                    </div>
                </div>
            </div>
        @endforeach
    </section>
    @endif
    @include('partials.it.reviews')
@else
    <div class="container-x py-12"><div class="prose-ggt text-lg">{!! $content !!}</div>
        <p class="mt-8"><x-button @click="$store.modal.show()">Get a Free Quote</x-button></p>
    </div>
    @include('partials.it.reviews')
    @include('partials.it.cta')
@endif
@endsection
