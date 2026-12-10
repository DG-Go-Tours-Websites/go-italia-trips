@extends('layouts.app')

{{-- Tour type page, laid out like goitaliatrips.com/self-drive/, /chauffeur-driven/ and /coach-tours/ (each has its own set of sections). --}}
@section('flush_footer', '1')
@section('content')
@php
    $copy = [
        'self-drive' => ['hero' => 'Find the Best Value Self Drive', 'title' => 'Self-Drive Vacations with Round-The-Clock Back Up', 'text' => [
            'A self-drive vacation in Italy gives you the freedom to explore the country at your own pace, backed by expert planning and 24/7 local support.',
            'Our carefully curated routes balance iconic highlights with charming backroads for a genuinely effortless and rewarding journey.',
            'With handpicked accommodations, detailed driving guidance, and logistics organized in advance, you can focus purely on the open road.',
            'Enjoy independent travel without the stress, knowing our continuous backup affords you total peace of mind to experience Italy exactly on your own terms.']],
        'chauffeur-driven' => ['hero' => 'Find the Best Chauffeur Driven', 'title' => 'Enjoy Chauffeur-Driven Vacations With Round-The-Clock Back Up', 'text' => [
            'Explore Italy in comfort and style with a private chauffeur, curated routes, handpicked stays, and 24/7 local support. Relax and enjoy the journey while we handle the details.']],
        'coach-tours' => ['hero' => 'Find the Best Value Coach Tours', 'title' => 'Enjoy Our Coach Tours With Round-The-Clock Back Up', 'text' => [
            'Discover Italy’s iconic destinations with expertly planned coach tours, modern coaches, knowledgeable guides, and 24/7 local support. Relax and enjoy the journey as we handle every detail.']],
    ][$type->slug] ?? ['hero' => 'Find the Best Value '.$type->name, 'title' => $type->name, 'text' => [strip_tags((string) $type->description)]];
    $heroStem = ['self-drive' => 'it-hero-self-drive', 'coach-tours' => 'it-hero-coach', 'chauffeur-driven' => 'it-hero-chauffeur'][$type->slug] ?? null;
    $hero = ($heroStem ? \App\Models\Media::byStem($heroStem)?->path : null) ?: $type->image;
    $block = \App\Models\Media::byStem('it-selfdrive-block')?->path;
    // six tours a page, as on the source
    $perPage = 6;
    $pages = max(1, (int) ceil($packages->count() / $perPage));
    $pageNo = min($pages, max(1, (int) request('page', 1)));
@endphp
@include('partials.it-hero', ['heroImage' => $hero, 'title' => $copy['hero'], 'highlight' => 'Trip to Italy', 'crumbs' => [['Home', route('home')], ['Services', route('packages.index')], [$type->name, null]]])

<section class="py-12 sm:py-16" aria-label="{{ $type->name }} tours">
    <div class="container-x">
        @if($packages->isEmpty())<p class="text-center">No tours listed yet. Ask us for a tailored trip.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages->forPage($pageNo, $perPage) as $p)<x-package-card :package="$p" :level="2"/>@endforeach</div>
            @if($pages > 1)
                <nav class="mt-10 flex justify-center gap-4 text-sm" aria-label="Tour pages">
                    @for($n = 1; $n <= $pages; $n++)
                        @if($n === $pageNo)<span aria-current="page" class="font-bold">Page {{ $n }}</span>
                        @else<a class="underline" href="{{ request()->fullUrlWithQuery(['page' => $n]) }}">Page {{ $n }}</a>@endif
                    @endfor
                </nav>
            @endif
        @endif
    </div>
</section>
@includeWhen($type->slug !== 'chauffeur-driven', 'partials.sections.how')
<section class="py-14 sm:py-20" aria-labelledby="about-type">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2">
        <x-picture :path="$block && $type->slug === 'self-drive' ? $block : $type->image" sizes="(min-width: 1024px) 40rem, 100vw" class="aspect-[2/1] w-full object-cover"/>
        <div>
            <h2 id="about-type" class="!font-sans !text-3xl !font-bold text-brand-navy">{{ $copy['title'] }}</h2>
            <div class="mt-4 space-y-3 text-sm">@foreach($copy['text'] as $para)<p>{{ $para }}</p>@endforeach</div>
            <x-button class="mt-6" data-title="Get a quote: {{ $type->name }}" data-prefill="Interested in: {{ $type->name }} tours."
                      @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get Quote Now!</x-button>
        </div>
    </div>
</section>
@if($type->slug === 'self-drive')
    @include('partials.it.offer')
    @include('partials.sections.banner')
@endif
@include('partials.it.reviews')
@include('partials.it.payments')
@include('partials.sections.partners', ['newsletter' => $type->slug !== 'chauffeur-driven'])
@includeWhen($type->slug !== 'chauffeur-driven', 'partials.it.guide')
@include('partials.it.cta')
@endsection
