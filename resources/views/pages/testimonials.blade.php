@extends('layouts.app')
@section('flush_footer', '1')

@section('content')
{{-- laid out like goitaliatrips.com/testimonials/ --}}
@include('partials.page-header', ['quiz' => true, 'title' => 'Testimonials', 'lead' => 'See what travelers from around the world are saying about their Italian journeys with us.', 'crumbs' => [['Home', route('home')], ['About Us', route('about')], ['Testimonials', null]]])

<section class="bg-[#f5f5f5] py-16 text-center lg:py-24" aria-label="Testimonials">
    <div class="container-x">
        @if($testimonials->isEmpty())
            <p class="mx-auto max-w-xl text-lg">Traveler reviews will appear here soon.</p>
        @else
            <ul class="mx-auto grid max-w-[1390px] gap-12 md:grid-cols-3">
                @foreach($testimonials as $r)
                    @php $face = 'images/it/review-'.\Illuminate\Support\Str::slug($r->name).'.jpg'; @endphp
                    <li class="relative px-6">
                        <img src="{{ asset('images/it/quote.png') }}" alt="" width="41" height="40" class="absolute right-8 top-0">
                        @if(is_file(public_path($face)))<img src="{{ asset($face) }}" alt="" width="52" height="52" loading="lazy" class="mx-auto mt-4 size-[3.25rem] rounded-full object-cover">@endif
                        <p class="mt-5 text-lg text-brand-navy">{{ $r->name }}</p>
                        @if($r->location)<p class="mt-1 text-xs text-brand-navy">{{ $r->location }}</p>@endif
                        <p class="mx-auto mt-7 max-w-80 text-sm text-black">&ldquo;{{ $r->quote }}&rdquo;</p>
                        @if($r->source)<p class="mt-7 flex items-center justify-center gap-2 text-xs text-[#1765cc]"><img src="{{ asset('images/it/google-g-small.png') }}" alt="" width="15" height="15" loading="lazy">{{ $r->source }}</p>@endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
@include('partials.sections.banner')
@include('partials.it.payments')
@include('partials.sections.partners')
@include('partials.it.guide')
@include('partials.it.cta')
@endsection
