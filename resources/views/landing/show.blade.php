@extends('layouts.app')
@section('landing', '1')

{{-- Google Ads landing page copied from goitaliatrips.com/{slug}/ (copy: database/seeders/data/landings.json, see LandingController). --}}
@section('content')
@php
    $img = fn (?string $url) => \App\Models\Media::src($url);
    $quote = fn (string $form = 'package_quote') => "\$store.modal.show({form:'{$form}'})";
    $h = $l['hero']; $in = $l['intro']; $dif = $l['difference']; $jo = $l['journeys']; $fe = $l['featured']; $cu = $l['custom'];
    $rv = $l['reviews']; $ea = $l['easy']; $of = $l['offer']; $ex = $l['experiences']; $pa = $l['payments'];
@endphp

{{-- HERO: copy left, the hero quiz right --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark pb-14 pt-32 text-white lg:pb-20 lg:pt-40">
    @if($img($h['bg']))<x-picture :path="$img($h['bg'])" :priority="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-black/50" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-10 lg:grid-cols-[1.1fr_1fr]">
        <div>
            @if($h['eyebrow'])<p class="text-sm font-bold tracking-[0.2em] text-brand-gold">{{ $h['eyebrow'] }}</p>@endif
            <h1 class="mt-4 !font-sans !text-4xl !font-bold uppercase leading-tight text-white lg:!text-5xl">{{ $h['title'] }}</h1>
            <p class="mt-5 max-w-xl text-lg">{{ $h['lead'] }}</p>
            <x-google-rating class="mt-8"/>
        </div>
        <div>
            @if($h['compare'])<p class="mb-3 text-center text-xl font-bold">{{ $h['compare'] }}</p>@endif
            <div class="quiz-light text-left"><x-hero-quiz/></div>
        </div>
    </div>
</section>

{{-- STATS --}}
<dl class="grid grid-cols-2 gap-6 bg-brand-navy py-8 text-center text-white md:grid-cols-4">
    @foreach($l['stats'] as [$n, $label])
        <div><dt class="sr-only">{{ $label }}</dt><dd><span class="block text-3xl font-bold text-brand-gold">{{ $n }}</span><span class="mt-1 block text-sm">{{ $label }}</span></dd></div>
    @endforeach
</dl>

{{-- INTRO --}}
<section class="py-16 lg:py-24" aria-labelledby="l-intro">
    <div class="container-x grid items-center gap-10 {{ $img($in['bg']) ? 'lg:grid-cols-2' : 'max-w-4xl text-center' }}">
        @if($img($in['bg']))<x-picture :path="$img($in['bg'])" sizes="(min-width: 1024px) 40rem, 100vw" class="aspect-[4/3] w-full object-cover"/>@endif
        <div>
            @if($in['eyebrow'])<p class="text-sm font-bold tracking-[0.2em] text-brand-red-dark">{{ $in['eyebrow'] }}</p>@endif
            <h2 id="l-intro" class="mt-3 !font-sans !text-3xl !font-bold text-brand-navy lg:!text-4xl">{{ $in['title'] }}</h2>
            @foreach($in['text'] as $p)<p class="mt-5 text-lg">{{ $p }}</p>@endforeach
            @if($in['features'])
                <ul class="mt-6 space-y-3 {{ $img($in['bg']) ? '' : 'inline-block text-left' }}">
                    @foreach($in['features'] as $f)<li class="flex gap-3"><x-icon name="check" class="mt-1 h-5 w-5 shrink-0 text-brand-red"/><span><strong>{{ $f['title'] }}</strong>@if($f['text']) <span class="block text-sm">{{ $f['text'] }}</span>@endif</span></li>@endforeach
                </ul>
            @endif
            @if($in['button'])<p class="mt-8"><button type="button" class="btn btn-primary uppercase" @click="{{ $quote() }}">{{ $in['button'] }}</button></p>@endif
        </div>
    </div>
</section>

{{-- DIFFERENCE --}}
<section class="bg-brand-navy-dark py-16 text-white lg:py-24" aria-labelledby="l-dif">
    <div class="container-x text-center">
        @if($dif['eyebrow'])<p class="text-sm font-bold tracking-[0.2em] text-brand-gold">{{ $dif['eyebrow'] }}</p>@endif
        <h2 id="l-dif" class="mt-3 !font-sans !text-3xl !font-bold text-white lg:!text-4xl">{{ $dif['title'] }}</h2>
        @if($dif['text'])<p class="mx-auto mt-5 max-w-3xl text-lg">{{ $dif['text'] }}</p>@endif
        <ul class="mt-12 grid gap-6 text-left sm:grid-cols-2 lg:grid-cols-4">
            @foreach($dif['items'] as $it)
                <li class="rounded-lg border border-white/20 bg-white/5 p-6">
                    @if($img($it['img'] ?? null))<x-picture :path="$img($it['img'])" sizes="3rem" class="mb-4 h-12 w-12 object-contain"/>@endif
                    <h3 class="!font-sans !text-xl !font-bold text-brand-gold">{{ $it['title'] }}</h3>
                    <p class="mt-3 text-sm">{{ $it['text'] }}</p>
                </li>
            @endforeach
        </ul>
        @if($dif['button'])<p class="mt-10"><button type="button" class="btn btn-primary uppercase" @click="{{ $quote() }}">{{ $dif['button'] }}</button></p>@endif
    </div>
</section>

{{-- JOURNEYS --}}
<section class="py-16 lg:py-24" aria-labelledby="l-jo">
    <div class="container-x text-center">
        @if($jo['eyebrow'])<p class="text-sm font-bold tracking-[0.2em] text-brand-red-dark">{{ $jo['eyebrow'] }}</p>@endif
        <h2 id="l-jo" class="!font-sans !text-3xl !font-bold text-brand-navy lg:!text-4xl">{{ $jo['title'] }}</h2>
        @if($jo['text'])<p class="mx-auto mt-5 max-w-3xl text-lg">{{ $jo['text'] }}</p>@endif
        <ul class="mt-12 grid gap-8 text-left md:grid-cols-3">
            @foreach($jo['cards'] as $c)
                <li class="flex flex-col overflow-hidden bg-white shadow-card">
                    @if($img($c['image']))<x-picture :path="$img($c['image'])" sizes="(min-width: 768px) 28rem, 100vw" class="aspect-[3/2] w-full object-cover"/>@endif
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="!font-sans !text-xl !font-bold text-brand-navy">{{ $c['title'] }}</h3>
                        @if($c['subtitle'])<p class="mt-1 text-sm font-bold uppercase text-brand-red-dark">{{ $c['subtitle'] }}</p>@endif
                        <p class="mt-3 text-sm">{{ $c['text'] }}</p>
                        <ul class="mt-4 flex-1 space-y-2 text-sm">@foreach($c['bullets'] as $b)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-red"/>{{ $b }}</li>@endforeach</ul>
                        <button type="button" class="btn btn-primary mt-6 self-start" data-title="{{ $c['title'] }}" data-prefill="Interested in: {{ $c['title'] }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $c['button'] ?: 'Get a Quote' }}</button>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- FEATURED PACKAGES --}}
@if($packages->isNotEmpty())
<section class="bg-[#f5f5f5] py-16 lg:py-24" aria-labelledby="l-fe">
    <div class="container-x">
        <div class="text-center">
            @if($fe['eyebrow'])<p class="text-sm font-bold tracking-[0.2em] text-brand-red-dark">{{ $fe['eyebrow'] }}</p>@endif
            <h2 id="l-fe" class="mt-3 !font-sans !text-3xl !font-bold text-brand-navy lg:!text-4xl">{{ $fe['title'] }}</h2>
            @if($fe['text'])<p class="mx-auto mt-5 max-w-3xl text-lg">{{ $fe['text'] }}</p>@endif
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p" :level="3" :badges="true" :inclusions="$fe['inclusions'] ?? null"/>@endforeach</div>
    </div>
</section>
@endif

{{-- CUSTOM TRIP --}}
<section class="py-16 lg:py-24" aria-labelledby="l-cu">
    <div class="container-x max-w-4xl rounded-lg bg-brand-navy px-6 py-12 text-center text-white sm:px-12">
        <h2 id="l-cu" class="!font-sans !text-3xl !font-bold text-white">{{ $cu['title'] }}</h2>
        <p class="mx-auto mt-5 max-w-2xl">{{ $cu['text'] }}</p>
        <ul class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm">@foreach($cu['ticks'] as $t)<li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-brand-gold"/>{{ $t }}</li>@endforeach</ul>
        <p class="mt-8 flex flex-wrap justify-center gap-3">
            <button type="button" class="btn btn-primary uppercase" @click="{{ $quote() }}">{{ $cu['buttons'][0] ?? 'Build my custom tour' }}</button>
            @if(isset($cu['buttons'][1]))<button type="button" class="btn border-2 border-white uppercase text-white hover:bg-white hover:text-brand-navy" @click="{{ $quote('package_question') }}">{{ $cu['buttons'][1] }}</button>@endif
        </p>
    </div>
</section>

{{-- PLACES --}}
<section class="pb-16 lg:pb-24" aria-label="Places">
    <ul class="container-x grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($l['places'] as $pl)
            <li class="relative isolate flex min-h-80 flex-col justify-end overflow-hidden p-6 text-white">
                @if($img($pl['image']))<x-picture :path="$img($pl['image'])" sizes="(min-width: 1024px) 28rem, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/80 to-transparent" aria-hidden="true"></div>
                <h3 class="!font-sans !text-2xl !font-bold uppercase text-white">{{ $pl['title'] }}</h3>
                <p class="mt-2 text-sm">{{ $pl['text'] }}</p>
                <button type="button" class="btn btn-primary btn-sm mt-4 self-start" data-title="Ask a travel expert" data-prefill="I would like to know more about {{ $pl['title'] }}." @click="$store.modal.show({form:'package_question', ...$el.dataset})">{{ $pl['button'] }}</button>
            </li>
        @endforeach
    </ul>
</section>

{{-- REVIEWS --}}
<section class="relative isolate overflow-hidden py-16 text-white lg:py-24" aria-labelledby="l-rv">
    @if($img($rv['bg']))<x-picture :path="$img($rv['bg'])" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/80" aria-hidden="true"></div>
    <div class="container-x text-center">
        <h2 id="l-rv" class="!font-sans !text-3xl !font-bold text-white lg:!text-4xl">{{ $rv['title'] }}</h2>
        @if($rv['rating'])<p class="mt-4 flex items-center justify-center gap-2"><img src="{{ asset('images/it/google-stars.png') }}" alt="" width="94" height="16" class="h-4 w-auto">{{ $rv['rating'] }}</p>@endif
        <ul class="mt-12 grid gap-6 text-left md:grid-cols-3">
            @foreach($rv['items'] as $r)
                <li class="flex flex-col rounded-lg bg-white p-6 text-brand-navy">
                    <img src="{{ asset('images/it/google-stars.png') }}" alt="5 stars" width="94" height="16" loading="lazy" class="h-4 w-auto self-start">
                    <blockquote class="mt-4 flex-1 text-sm text-black">{{ $r['quote'] }}</blockquote>
                    <p class="mt-6 flex items-center gap-3">
                        @if($img($r['photo']))<x-picture :path="$img($r['photo'])" sizes="3rem" class="size-12 rounded-full object-cover"/>@endif
                        <span><strong class="block">{{ $r['name'] }}</strong><span class="block text-xs">{{ $r['location'] }}@if($r['date']) · {{ $r['date'] }}@endif</span></span>
                    </p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- EASY vs DIY --}}
<section class="py-16 lg:py-24" aria-labelledby="l-ea">
    <div class="container-x">
        <div class="text-center">
            <h2 id="l-ea" class="!font-sans !text-3xl !font-bold text-brand-navy lg:!text-4xl">{{ $ea['title'] }}</h2>
            <p class="mx-auto mt-5 max-w-3xl text-lg">{{ $ea['text'] }}</p>
        </div>
        <div class="mt-12 grid gap-8 lg:grid-cols-3">
            <div class="relative">
                @if($img($ea['image']))<x-picture :path="$img($ea['image'])" sizes="(min-width: 1024px) 26rem, 100vw" class="aspect-[4/5] w-full object-cover"/>@endif
                @if($ea['badge'])<p class="absolute bottom-4 left-4 right-4 rounded-lg bg-white p-4 text-center text-brand-navy shadow-lg"><strong class="block text-lg">{{ $ea['badge'] }}</strong><span class="text-sm">{{ $ea['badgeSub'] }}</span></p>@endif
            </div>
            <div class="rounded-lg border-2 border-brand-navy p-6">
                <ul class="space-y-5">@foreach($ea['items'] as $it)<li class="flex gap-3"><x-icon name="check" class="mt-1 h-5 w-5 shrink-0 text-brand-red"/><span><strong class="block text-brand-navy">{{ $it['title'] }}</strong><span class="text-sm">{{ $it['text'] }}</span></span></li>@endforeach</ul>
                @if($ea['box'])<div class="mt-6 rounded-lg bg-brand-navy p-5 text-white"><strong class="block">{{ $ea['box']['title'] }}</strong><p class="mt-2 text-sm">{{ $ea['box']['text'] }}</p></div>@endif
                @if($ea['button'])<button type="button" class="btn btn-primary mt-6 w-full" @click="{{ $quote() }}">{{ $ea['button'] }}</button>@endif
            </div>
            <div class="rounded-lg border-2 border-black/10 bg-[#f5f5f5] p-6">
                @if($ea['diyLabel'])<p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-red-dark">{{ $ea['diyLabel'] }}</p>@endif
                <h3 class="mt-2 !font-sans !text-2xl !font-bold text-brand-navy">{{ $ea['diyTitle'] }}</h3>
                <ul class="mt-5 space-y-5">@foreach($ea['diy'] as $it)<li class="flex gap-3"><x-icon name="x" class="mt-1 h-5 w-5 shrink-0 text-brand-red"/><span><strong class="block text-brand-navy">{{ $it['title'] }}</strong><span class="text-sm">{{ $it['text'] }}</span></span></li>@endforeach</ul>
                @if($ea['diyButton'])<button type="button" class="btn btn-outline mt-6 w-full" @click="{{ $quote() }}">{{ $ea['diyButton'] }}</button>@endif
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="bg-[#f5f5f5] py-16 lg:py-24" aria-labelledby="l-faq">
    <div class="container-x max-w-3xl">
        <h2 id="l-faq" class="text-center !font-sans !text-3xl !font-bold text-brand-navy">{{ $l['faq']['title'] }}</h2>
        <div class="mt-10 space-y-3">@foreach($l['faq']['items'] as $f)<x-faq-item :question="$f['q']" :open="$loop->first">{{ $f['a'] }}</x-faq-item>@endforeach</div>
    </div>
</section>

{{-- ORGANIZER OFFER --}}
<section class="relative isolate overflow-hidden py-20 text-center text-white lg:py-28" aria-labelledby="l-of">
    @if($img($of['bg']))<x-picture :path="$img($of['bg'])" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-black/55" aria-hidden="true"></div>
    <div class="container-x max-w-3xl">
        @if($of['eyebrow'])<p class="text-sm font-bold tracking-[0.2em] text-brand-gold">{{ $of['eyebrow'] }}</p>@endif
        <h2 id="l-of" class="mt-3 !font-sans !text-3xl !font-bold text-white lg:!text-4xl">{{ $of['title'] }}</h2>
        <p class="mt-5 text-lg">{{ $of['text'] }}</p>
        @if($of['button'])<p class="mt-8"><button type="button" class="btn btn-primary uppercase" data-title="{{ $of['button'] }}" data-prefill="I am a group organizer and would like the group savings." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $of['button'] }}</button></p>@endif
    </div>
</section>

{{-- EXPERIENCES --}}
<section class="py-16 lg:py-24" aria-labelledby="l-ex">
    <div class="container-x">
        <div class="text-center">
            <h2 id="l-ex" class="!font-sans !text-3xl !font-bold text-brand-navy lg:!text-4xl">{{ $ex['title'] }}</h2>
            <p class="mx-auto mt-5 max-w-3xl text-lg">{{ $ex['text'] }}</p>
        </div>
        <ul class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-3">
            @foreach($ex['items'] as $it)
                <li class="relative isolate flex aspect-[4/3] items-end overflow-hidden p-4 text-white">
                    @if($img($it['image']))<x-picture :path="$img($it['image'])" sizes="(min-width: 1024px) 28rem, 50vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/75 to-transparent" aria-hidden="true"></div>
                    <p class="font-bold leading-tight"><span class="block text-lg sm:text-xl">{{ $it['line1'] }}</span><span class="block text-sm">{{ $it['line2'] }}</span></p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- PAYMENTS --}}
<section class="bg-[#f5f5f5] py-16 lg:py-24" aria-labelledby="l-pa">
    <div class="container-x text-center">
        <h2 id="l-pa" class="mx-auto max-w-3xl !font-sans !text-3xl !font-bold text-black lg:!text-4xl">{{ $pa['title'] }}</h2>
        <ul class="mx-auto mt-12 grid max-w-[1270px] gap-5 text-left sm:grid-cols-2 lg:grid-cols-4">
            @foreach($pa['items'] as $it)
                <li class="rounded-lg border border-brand-navy-soft p-8 {{ $loop->first ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy' }}">
                    <img src="{{ asset('images/it/icon-pay-'.min(4, $loop->iteration).'.png') }}" alt="" width="56" height="56" loading="lazy" class="size-14 brightness-0 {{ $loop->first ? 'invert' : '' }}">
                    <h3 class="mt-8 !font-sans !text-xl !font-bold leading-tight">{{ $it['title'] }}</h3>
                    <p class="mt-4 leading-tight">{{ $it['text'] }}</p>
                </li>
            @endforeach
        </ul>
        @if($pa['button'])<p class="mt-10"><button type="button" class="btn btn-primary" @click="{{ $quote() }}">{{ $pa['button'] }}</button></p>@endif
    </div>
</section>
@endsection
