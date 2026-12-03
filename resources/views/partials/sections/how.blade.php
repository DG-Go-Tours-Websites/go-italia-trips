{{-- 2. FOUR PROMISES --}}
<section class="bg-brand-cream py-14 sm:py-20" aria-label="Why travel with us">
    <ul class="container-x grid gap-10 text-center sm:grid-cols-2 lg:grid-cols-4">
        @foreach([['pizza', 'Authentic & Local Experience', 'Handcrafted Italian journeys designed by locals — real places, real food, real Italy.'],
            ['car', 'Flexibility, Freedom & Best Value', 'Italy your way: flexible, expertly curated trips that deliver exceptional value without unnecessary extras.'],
            ['glass', 'Food, Culture & Immersion', 'More than sightseeing — taste, drive, and live Italy through immersive local experiences.'],
            ['clock', 'Stress-Free Planning', 'Every detail planned for you, from routes to stays, so you can simply enjoy Italy at its finest.']] as [$ic, $t, $d])
            <li>
                <span class="mx-auto grid size-24 place-items-center rounded-full bg-brand-red text-white" aria-hidden="true"><x-icon :name="$ic" class="h-11 w-11"/></span>
                <h2 class="mt-5 !font-sans !text-lg !font-bold text-black">{{ $t }}</h2>
                <p class="mx-auto mt-3 max-w-60 text-sm">{{ $d }}</p>
            </li>
        @endforeach
    </ul>
</section>

