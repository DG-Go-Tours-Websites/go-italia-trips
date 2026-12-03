{{-- 3. INTRO --}}
<section class="py-16 sm:py-24" aria-labelledby="intro-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2">
        @if($img = \App\Models\Media::byStem('it-site-hero'))<x-picture :path="$img->path" sizes="(min-width: 1024px) 50vw, 100vw" class="aspect-[10/9] w-full object-cover"/>@endif
        <div>
            <h2 id="intro-title" class="!font-sans !font-bold text-brand-navy">Italy Getaways, Vacation Packages & Tours</h2>
            <div class="mt-6 space-y-4">
                <p>Go Italia Trips is an Italy-founded and locally run travel company creating personalized journeys across Italy. From affordable escapes to premium experiences, every trip is tailored to your style, interests, and budget.</p>
                <p><a href="{{ route('team') }}" class="text-brand-red">Our team of Italian locals</a> brings deep knowledge of Italy’s culture, history, and hidden gems, combining iconic sights with authentic experiences beyond the usual tourist routes.</p>
                <p>Travel seamlessly from the Alps to the southern coast with carefully planned routes, accommodations, and experiences—no unnecessary detours, hidden costs, or rigid schedules.</p>
                <p>Perfect for solo travelers, couples, families, and groups, we create tailored Italian adventures that make exploring Italy easy, authentic, and unforgettable.</p>
            </div>
            <x-button class="mt-8" @click="$store.modal.show()">Get Quote Now!</x-button>
        </div>
    </div>
</section>
