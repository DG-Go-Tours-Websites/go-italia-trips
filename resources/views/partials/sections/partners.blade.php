{{-- 10b. PARTNERS: sister travel brands, scrolling logo strip (logos in public/images/partners) --}}
@php
    $partners = [
        ['go-asian-tours', 'Go Asian Tours', 209, 66],
        ['henit', 'Henit.ie', 204, 75],
        ['go-iceland-tours', 'Go Iceland Tours', 193, 72],
        ['go-scottish-tours', 'Go Scottish Tours', 204, 76],
        ['go-rail-travel', 'Go Rail Travel', 632, 147],
        ['go-italia-trips', 'Go Italia Trips', 975, 256],
        ['stagit', 'Stagit.ie', 204, 75],
        ['go-irish-tours', 'Go Irish Tours', 243, 88],
        ['go-euro-golf', 'Go Euro Golf', 215, 54],
    ];
@endphp
<section class="bg-[#06360b] py-16 text-center text-white lg:py-24" aria-labelledby="partners-title">
    <img src="{{ asset('images/it/icon-partners.png') }}" alt="" width="67" height="76" loading="lazy" class="mx-auto">
    <h2 id="partners-title" class="mt-8 !font-sans !text-4xl !font-normal uppercase text-white lg:!text-[2.5rem]">Our Partners</h2>
    <div class="marquee mt-16" aria-label="Our partner travel brands">
        <div class="marquee-track items-center gap-28 pr-28" style="animation-duration: 40s">
            @foreach([false, true] as $dup)
                @foreach($partners as [$file, $name, $w, $h])
                    <img src="{{ asset('images/partners/'.$file.'.png') }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $dup ? '' : $name }}" @if($dup) aria-hidden="true" @endif loading="lazy" decoding="async" class="h-16 w-auto max-w-none shrink-0 lg:h-[4.5rem]">
                @endforeach
            @endforeach
        </div>
    </div>
</section>
@unless(($newsletter ?? true) === false)@include('partials.it.newsletter')@endunless
