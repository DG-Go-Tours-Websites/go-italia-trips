{{-- Four promises (icons as on the source site) --}}
<section class="bg-brand-cream py-16 lg:pb-40 lg:pt-24" aria-label="Why travel with us">
    <ul class="container-x grid max-w-[1450px] gap-10 text-center sm:grid-cols-2 lg:grid-cols-4 lg:px-12">
        @foreach([['Authentic & Local Experience', 'Handcrafted Italian journeys designed by locals — real places, real food, real Italy.'],
            ['Flexibility, Freedom & Best Value', 'Italy your way: flexible, expertly curated trips that deliver exceptional value without unnecessary extras.'],
            ['Food, Culture & Immersion', 'More than sightseeing — taste, drive, and live Italy through immersive local experiences.'],
            ['Stress-Free Planning', 'Every detail planned for you, from routes to stays, so you can simply enjoy Italy at its finest.']] as [$t, $d])
            <li class="mx-auto max-w-[17.5rem]">
                <img src="{{ asset('images/it/promise-'.$loop->iteration.'.png') }}" alt="" width="96" height="96" loading="lazy" class="mx-auto size-24">
                <h2 class="mt-8 !font-sans !text-xl !font-bold leading-tight text-black">{{ $t }}</h2>
                <p class="mt-5 text-base leading-tight text-black">{{ $d }}</p>
            </li>
        @endforeach
    </ul>
</section>
