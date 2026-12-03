@extends('layouts.app')

{{-- City page, laid out like goitaliatrips.com/city/{city}/ --}}
@section('flush_footer', '1')
@section('content')
@include('partials.collection-hero', ['heroImage' => $destination->image, 'title' => 'City: '.$destination->name, 'lead' => null, 'crumbs' => [['Home', route('home')], ['By Cities', route('destinations.index')], [$destination->name, null]]])
<section class="py-14 sm:py-20" aria-labelledby="city-title">
    <div class="container-x">
        <h2 id="city-title" class="text-center !font-sans !text-3xl !font-bold text-brand-navy-dark">Make {{ $destination->name }} Your Next Great Escape</h2>
        <p class="mt-3 text-center text-sm italic text-black/60">{{ $destination->summary }}</p>
        @if($packages->isEmpty())<p class="mt-10 text-center">No tours listed here yet. Ask us for a tailored trip.</p>
        @else<div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p"/>@endforeach</div>@endif
        @include('partials.it.custom-box', ['title' => 'Didn’t Find the Right City Tour?', 'text' => 'Tell us what you’d love to see, and our Italy travel specialists will create a personalized city itinerary around your interests, travel style, and pace.', 'button' => 'Plan My Custom Italy City Tour'])
    </div>
</section>
@include('partials.it.reviews')
@include('partials.it.intro')
@include('partials.sections.partners')
@include('partials.it.cta')
@endsection
