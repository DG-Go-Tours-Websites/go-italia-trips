{{-- SAVINGS BANNER (offer copied from the source site: confirm before launch) Hidden on phones (below md). --}}
<section class="hidden pb-16 md:block lg:pb-24" aria-labelledby="offer-title">
    <div class="container-x">
        <div class="grid overflow-hidden rounded-xl bg-[#06360b] text-white lg:grid-cols-[626px_1fr] lg:min-h-[320px]">
            <div class="relative"><img src="{{ asset('images/it/offer.png') }}" alt="Italian harbour town" width="552" height="274" loading="lazy" class="h-full w-full object-cover object-right">
                <img src="{{ asset('images/it/offer-badge.png') }}" alt="Get $1000 off" width="165" height="165" loading="lazy" class="absolute right-0 top-1/2 size-28 -translate-y-1/2 lg:size-40"></div>
            <div class="p-8 lg:py-14 lg:pl-14 lg:pr-12">
                <h2 id="offer-title" class="it-h2 text-brand-cream">Limited-Time Italy Tour Savings</h2>
                <p class="mt-5 max-w-[660px] !font-sans !font-normal text-lg leading-snug">Save up to €1,000 on selected 2027 Italy tours when you reserve by February 20th. Secure outstanding value on a personalized Italian journey—self-drive, guided, or coach—designed around how you want to travel.</p>
                <button type="button" class="btn mt-8 min-w-72 bg-white !text-xl !font-bold text-brand-navy hover:bg-brand-gold" @click="$store.modal.show()">Get Offer Now!</button>
            </div>
        </div>
    </div>
</section>
