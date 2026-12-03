@extends('layouts.app')

@section('flush_footer', '1')
@section('content')
@include('partials.collection-hero', ['heroImage' => $destinations->first()?->image, 'title' => 'Explore Italy’s Cities', 'lead' => null, 'crumbs' => [['Home', route('home')], ['By Cities', null]]])
<section class="py-14 sm:py-20" aria-labelledby="list-title">
    <div class="container-x">
        <h2 id="list-title" class="text-center !font-sans !text-3xl !font-bold text-brand-navy-dark">Find Your Perfect Italy Trip</h2>
        <ul class="mx-auto mt-12 grid max-w-5xl gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($destinations as $o)
                <li><a href="{{ route('destinations.show', $o->slug) }}" class="group relative isolate grid aspect-[7/5] place-items-center overflow-hidden text-center text-white">
                    @if($o->image)<x-picture :path="$o->image" sizes="(min-width: 1024px) 20rem, (min-width: 640px) 45vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif
                    <span class="absolute inset-0 -z-10 bg-black/40 transition group-hover:bg-black/25" aria-hidden="true"></span>
                    <span class="px-3 text-lg font-bold">{{ $o->name }}</span>
                </a></li>
            @endforeach
        </ul>
        @include('partials.it.custom-box', ['title' => 'Didn’t Find the Right City Tour?', 'text' => 'Tell us what you’d love to see, and our Italy travel specialists will create a personalized city itinerary around your interests, travel style, and pace.', 'button' => 'Plan My Custom Italy City Tour'])
    </div>
</section>
@include('partials.it.reviews')
@include('partials.it.intro')
@include('partials.sections.partners')
@include('partials.it.cta')
@endsection
