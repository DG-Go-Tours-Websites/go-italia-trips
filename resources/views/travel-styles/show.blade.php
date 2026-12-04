@extends('layouts.app')

{{-- Traveler type page, laid out like goitaliatrips.com/traveler-types/{type}/ --}}
@section('flush_footer', '1')
@section('content')
@include('partials.collection-hero', ['heroImage' => $style->image, 'title' => 'Discover Italy With '.$style->name, 'lead' => null, 'crumbs' => [['Home', route('home')], ['Traveler Types', route('travel-styles.index')], [$style->name, null]]])
<section class="py-14 sm:py-20" aria-labelledby="style-title">
    <div class="container-x">
        <h2 id="style-title" class="text-center !font-sans !text-3xl !font-bold text-brand-navy-dark">Find Your Perfect Italy Trip</h2>
        <p class="mt-3 text-center text-sm italic text-black/60">Explore handpicked Italian tours for {{ $style->name }}, tailored to your interests and travel style.</p>
        @if($packages->isEmpty())<p class="mt-10 text-center">No tours listed for this style yet. Ask us for a tailored trip.</p>
        @else<div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p"/>@endforeach</div>@endif
        @include('partials.it.custom-box', ['title' => 'Didn’t Find the Right Italy Trip for Your Travel Style?', 'text' => 'Tell us how you love to travel, whether as a couple, family, solo traveler, or food and wine lover. Our Italy specialists will tailor an itinerary to your interests and pace.', 'button' => 'Plan My Custom Italy City Tour'])
    </div>
</section>
@include('partials.it.reviews')
@include('partials.sections.why')
@include('partials.it.payments')
@include('partials.it.cta')
@endsection
