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
<section class="bg-brand-navy-dark py-14 text-center text-white sm:py-20" aria-labelledby="partners-title">
    <h2 id="partners-title" class="!font-sans !text-3xl !font-normal uppercase text-white">Our Partners</h2>
    <div class="marquee mt-10" aria-label="Our partner travel brands">
        <div class="marquee-track items-center gap-14 pr-14" style="animation-duration: 40s">
            @foreach([false, true] as $dup)
                @foreach($partners as [$file, $name, $w, $h])
                    <img src="{{ asset('images/partners/'.$file.'.png') }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $dup ? '' : $name }}" @if($dup) aria-hidden="true" @endif loading="lazy" decoding="async" class="h-12 w-auto max-w-none shrink-0 sm:h-14">
                @endforeach
            @endforeach
        </div>
    </div>
</section>
