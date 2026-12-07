{{-- Reviews, in the source layout. Only testimonials switched on in Admin > Testimonials are shown. Phones: one review at a time, swipe carousel with arrows + dots (data-carousel="md"); 3 columns from md up. --}}
@php $testimonials = $testimonials ?? \App\Models\Testimonial::active()->get(); @endphp
@if($testimonials->isNotEmpty())
<section class="bg-[#f5f5f5] py-16 text-center lg:py-28" aria-labelledby="rev-title">
    <div class="container-x">
        <h2 id="rev-title" class="mx-auto max-w-2xl !font-sans !text-3xl !font-medium text-brand-navy-soft lg:!text-[2.5rem]">What Travelers Are Saying About Our Tours</h2>
        <ul class="mx-auto mt-12 flex max-w-[1390px] snap-x snap-mandatory overflow-x-auto [scrollbar-width:none] md:mt-16 md:grid md:grid-cols-3 md:gap-12 md:overflow-visible [&::-webkit-scrollbar]:hidden" data-carousel="md">
            @foreach($testimonials->take($limit ?? 3) as $r)
                @php $face = 'images/it/review-'.\Illuminate\Support\Str::slug($r->name).'.jpg'; @endphp
                <li class="relative w-full shrink-0 snap-center px-6 md:w-auto">
                    <img src="{{ asset('images/it/quote.png') }}" alt="" width="41" height="40" class="absolute right-8 top-0">
                    @if(is_file(public_path($face)))<img src="{{ asset($face) }}" alt="" width="52" height="52" loading="lazy" class="mx-auto mt-4 size-[3.25rem] rounded-full object-cover">@endif
                    <p class="mt-5 text-lg text-brand-navy">{{ $r->name }}</p>
                    @if($r->location)<p class="mt-1 text-xs text-brand-navy">{{ $r->location }}</p>@endif
                    <p class="mx-auto mt-7 max-w-80 text-sm text-black">&ldquo;{{ $r->quote }}&rdquo;</p>
                    @if($r->source)<p class="mt-7 flex items-center justify-center gap-2 text-xs text-[#1765cc]"><img src="{{ asset('images/it/google-g-small.png') }}" alt="" width="15" height="15" loading="lazy">{{ $r->source }}</p>@endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
