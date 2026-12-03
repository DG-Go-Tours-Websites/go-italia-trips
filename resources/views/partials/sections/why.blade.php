{{-- 6. WHY CHOOSE --}}
<section class="bg-brand-navy-dark py-16 text-center text-white sm:py-24" aria-labelledby="why-title">
    <div class="container-x">
        <h2 id="why-title" class="!font-sans !font-bold text-white">Why Choose Go Italia Trips?</h2>
        <ul class="mt-14 flex flex-wrap justify-center gap-y-12">
            @foreach([['7', 'Curated Journeys', 'Every tour is thoughtfully designed to showcase Italy’s highlights and lesser-known gems, creating well-balanced itineraries that combine iconic sights with authentic local experiences.'],
                ['6', 'Local Insights', 'Our Italian experts share genuine cultural knowledge, local tips, and regional insights that help you experience Italy beyond the typical tourist perspective.'],
                ['5', 'Tailored For You', 'Each itinerary is customized to match your travel style, pace, and preferences, whether you choose a self-drive adventure, guided tour, private journey, or coach experience.'],
                ['4', 'Exceptional Value', 'We offer affordable, mid-range, and premium tour options that deliver outstanding value while maintaining quality, comfort, and carefully selected experiences.'],
                ['1', 'Hassle-Free Travel', 'From accommodations and transportation to routes and activities, every detail is organized in advance to ensure a smooth, stress-free travel experience.'],
                ['2', 'Memories That Last', 'Explore Italy’s diverse landscapes, historic cities, and cultural treasures while creating meaningful moments you’ll remember long after your journey ends.'],
                ['3', '24/7 Support', 'Our dedicated team is available around the clock to assist you before and during your trip, providing confidence and peace of mind throughout your travels.']] as [$icon, $t, $d])
                <li class="w-full px-4 sm:w-1/2 lg:w-1/4">
                    <img src="{{ asset('images/why/icon-'.$icon.'.png') }}" alt="" width="64" height="64" loading="lazy" class="mx-auto h-16 w-16 object-contain opacity-80">
                    <h3 class="mt-5 !font-sans !text-lg !font-bold">{{ $t }}</h3>
                    <p class="mx-auto mt-3 max-w-64 text-sm text-white/75">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

