{{-- "Italy Getaways" block --}}
<section class="py-16 lg:py-24" aria-labelledby="intro-title">
    <div class="container-x grid items-center gap-8 lg:grid-cols-[675px_1fr]">
        @if($img = \App\Models\Media::byStem('it-site-hero'))<x-picture :path="$img->path" sizes="(min-width: 1024px) 675px, 100vw" class="aspect-[675/573] w-full rounded-lg object-cover"/>@endif
        <div class="max-w-[660px]">
            <h2 id="intro-title" class="it-h2 text-brand-navy">Italy Getaways, Vacation<br class="hidden lg:block"> Packages & Tours</h2>
            <div class="mt-8 space-y-5 text-lg leading-[1.45] text-[#333]">
                <p>Go Italia Trips is an Italy-founded and locally run travel company creating personalized journeys across Italy. From affordable escapes to premium experiences, every trip is tailored to your style, interests, and budget.</p>
                <p><a href="{{ route('team') }}" class="text-brand-red underline underline-offset-2">Our team of Italian locals</a> brings deep knowledge of Italy’s culture, history, and hidden gems, combining iconic sights with authentic experiences beyond the usual tourist routes.</p>
                <p>Travel seamlessly from the Alps to the southern coast with carefully planned routes, accommodations, and experiences—no unnecessary detours, hidden costs, or rigid schedules.</p>
                <p>Perfect for solo travelers, couples, families, and groups, we create tailored Italian adventures that make exploring Italy easy, authentic, and unforgettable.</p>
            </div>
            <button type="button" class="btn btn-primary mt-10 !text-xl !font-bold" @click="$store.modal.show()">Get Quote Now!</button>
        </div>
    </div>
</section>
