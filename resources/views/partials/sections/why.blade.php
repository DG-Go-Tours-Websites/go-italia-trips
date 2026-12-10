{{-- Why choose us, over the Italian skyline silhouette Phones: one card at a time, swipe carousel with light arrows + dots (data-carousel="sm"). --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark py-16 text-center text-white lg:py-24" aria-labelledby="why-title">
    <img src="{{ asset('images/it/why-bg.png') }}" alt="" loading="lazy" class="pointer-events-none absolute inset-x-0 top-[20%] -z-10 h-[75%] w-full object-cover opacity-30">
    <div class="container-x">
        <h2 id="why-title" class="!font-sans !text-4xl !font-bold text-white lg:!text-[3.625rem]">Why Choose Go Italia Trips?</h2>
        <ul class="mx-auto mt-14 flex max-w-[1400px] snap-x snap-mandatory overflow-x-auto [scrollbar-width:none] sm:flex-wrap sm:justify-center sm:gap-y-14 sm:overflow-visible lg:mt-28 [&::-webkit-scrollbar]:hidden" data-carousel="sm" data-carousel-light>
            @foreach([['7', 'Curated Journeys', 'Every tour is thoughtfully designed to showcase Italy’s highlights and lesser-known gems, creating well-balanced itineraries that combine iconic sights with authentic local experiences.'],
                ['6', 'Local Insights', 'Our Italian experts share genuine cultural knowledge, local tips, and regional insights that help you experience Italy beyond the typical tourist perspective.'],
                ['5', 'Tailored for You', 'Each itinerary is customized to match your travel style, pace, and preferences, whether you choose a self-drive adventure, guided tour, private journey, or coach experience.'],
                ['4', 'Exceptional Value', 'We offer affordable, mid-range, and premium tour options that deliver outstanding value while maintaining quality, comfort, and carefully selected experiences.'],
                ['1', 'Hassle-Free Travel', 'From accommodations and transportation to routes and activities, every detail is organized in advance to ensure a smooth, stress-free travel experience.'],
                ['2', 'Memories That Last', 'Explore Italy’s diverse landscapes, historic cities, and cultural treasures while creating meaningful moments you’ll remember long after your journey ends.'],
                ['3', '24/7 Support', 'Our dedicated team is available around the clock to assist you before and during your trip, providing confidence and peace of mind throughout your travels.']] as [$icon, $t, $d])
                <li class="relative w-full shrink-0 snap-center px-8 sm:w-1/2 sm:px-5 lg:w-1/4">
                    <img src="{{ asset('images/why/icon-'.$icon.'.png') }}" alt="" width="64" height="64" loading="lazy" class="mx-auto size-16 object-contain">
                    <h3 class="mt-7 !font-sans !text-xl !font-bold">{{ $t }}</h3>
                    <p class="mx-auto mt-5 max-w-[17.5rem] text-base leading-tight text-white">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
