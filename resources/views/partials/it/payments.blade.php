{{-- 11. PAYMENTS --}}
<section class="bg-[#f5f5f5] py-16 sm:py-24" aria-labelledby="pay-title">
    <div class="container-x">
        <h2 id="pay-title" class="mx-auto max-w-xl text-center text-black">Stress-Free Payments with Our Simple Online Booking System</h2>
        <p class="mx-auto mt-4 max-w-2xl text-center">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
        <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([['No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.', 'document'], ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.', 'shield'],
                ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.', 'check'], ['Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.', 'adjust']] as [$t, $d, $ic])
                <li class="rounded-md border border-brand-navy p-6 transition hover:bg-brand-navy hover:text-white {{ $loop->first ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy' }}">
                    <span class="grid size-12 place-items-center rounded-full border border-current" aria-hidden="true"><x-icon :name="$ic" class="h-6 w-6"/></span>
                    <h3 class="mt-8 !font-sans !text-base !font-bold">{{ $t }}</h3>
                    <p class="mt-3 text-sm">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
