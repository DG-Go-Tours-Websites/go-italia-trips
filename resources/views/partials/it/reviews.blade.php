{{-- 9. REVIEWS: only testimonials switched on in the admin are shown --}}
@php $testimonials = $testimonials ?? \App\Models\Testimonial::active()->get(); @endphp
@if($testimonials->isNotEmpty())
<section class="bg-[#f5f5f5] py-16 text-center sm:py-24" aria-labelledby="rev-title">
    <div class="container-x">
        <h2 id="rev-title" class="mx-auto max-w-xl !font-sans !font-normal text-brand-navy-soft">What Travelers Are Saying About Our Tours</h2>
        <ul class="mt-12 grid gap-8 md:grid-cols-3">
            @foreach($testimonials->take($limit ?? 3) as $r)<li><p class="font-bold text-brand-navy">{{ $r->name }}</p><p class="mt-4 text-sm">&ldquo;{{ $r->quote }}&rdquo;</p></li>@endforeach
        </ul>
    </div>
</section>
@endif
