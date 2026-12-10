{{-- Payments cards. Phones: swipe carousel with arrows + dots (data-carousel="sm"); grid from sm up --}}
<section class="bg-[#f5f5f5] py-16 lg:py-24" aria-labelledby="pay-title">
    <div class="container-x">
        <h2 id="pay-title" class="mx-auto max-w-[850px] text-center !text-3xl text-black lg:!text-[2.5rem]">Stress-Free Payments with Our Simple Online Booking System</h2>
        <p class="mx-auto mt-6 max-w-[850px] text-center text-lg text-black">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
        <ul class="-mx-4 mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 py-2 [scrollbar-width:none] sm:mx-auto sm:mt-14 sm:grid sm:max-w-[1270px] sm:grid-cols-2 sm:gap-5 sm:overflow-visible sm:px-0 sm:py-0 lg:grid-cols-4 [&::-webkit-scrollbar]:hidden" data-carousel="sm">
            @foreach([['No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.'], ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.'],
                ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.'], ['Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.']] as [$t, $d])
                <li class="group relative min-h-80 w-[85%] shrink-0 snap-center rounded-lg sm:w-auto border border-brand-navy-soft p-8 shadow-sm transition hover:bg-brand-navy hover:text-white {{ $loop->first ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy' }}">
                    <img src="{{ asset('images/it/icon-pay-'.$loop->iteration.'.png') }}" alt="" width="56" height="56" loading="lazy" class="size-14 brightness-0 group-hover:invert {{ $loop->first ? 'invert' : '' }}">
                    <h3 class="mt-10 max-w-52 !font-sans !text-xl !font-bold leading-tight">{{ $t }}</h3>
                    <p class="mt-4 text-lg leading-tight">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
