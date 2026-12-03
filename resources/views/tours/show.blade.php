@extends('layouts.app')

{{-- Tour type page, laid out like goitaliatrips.com/self-drive/ --}}
@section('flush_footer', '1')
@section('content')
@php
    $label = ['self-drive' => 'Self Drive', 'coach-tours' => 'Coach Tours', 'chauffeur-driven' => 'Chauffeur Driven'][$type->slug] ?? $type->name;
    $heroStem = ['self-drive' => 'it-hero-self-drive', 'coach-tours' => 'it-hero-coach', 'chauffeur-driven' => 'it-hero-chauffeur'][$type->slug] ?? null;
    $hero = ($heroStem ? \App\Models\Media::byStem($heroStem)?->path : null) ?: $type->image;
    $block = \App\Models\Media::byStem('it-selfdrive-block')?->path;
@endphp
@include('partials.it-hero', ['heroImage' => $hero, 'title' => 'Find the Best Value '.$label, 'highlight' => 'Trip to Italy', 'crumbs' => [['Home', route('home')], ['Services', route('packages.index')], [$type->name, null]]])

<section class="py-12 sm:py-16" aria-label="{{ $type->name }} tours">
    <div class="container-x">
        @if($packages->isEmpty())<p class="text-center">No tours listed yet. Ask us for a tailored trip.</p>
        @else<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p" :level="2" compact/>@endforeach</div>@endif
    </div>
</section>
@include('partials.sections.how')
<section class="py-14 sm:py-20" aria-labelledby="about-type">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2">
        <x-picture :path="$block && $type->slug === 'self-drive' ? $block : $type->image" sizes="(min-width: 1024px) 40rem, 100vw" class="aspect-[2/1] w-full object-cover"/>
        <div>
            <h2 id="about-type" class="!font-sans !text-3xl !font-bold text-brand-navy">{{ ['self-drive' => 'Self-Drive Vacations with Round-The-Clock Back Up', 'coach-tours' => 'Coach Tours: Italy Made Easy, Together', 'chauffeur-driven' => 'Chauffeur-Driven: Sit Back and Enjoy the Journey'][$type->slug] ?? $type->name }}</h2>
            <div class="mt-4 text-sm">{!! $type->description !!}</div>
            <x-button class="mt-6" data-title="Get a quote: {{ $type->name }}" data-prefill="Interested in: {{ $type->name }} tours."
                      @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get Quote Now!</x-button>
        </div>
    </div>
</section>
@include('partials.it.reviews')
@if($faqs->isNotEmpty())@include('partials.sections.faq', ['faqTitle' => 'Questions about '.strtolower($type->name).' tours'])@endif
@include('partials.sections.why')
@include('partials.it.payments')
@include('partials.sections.partners')
@include('partials.it.cta')
@endsection
