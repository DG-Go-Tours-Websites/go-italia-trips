{{-- Newsletter band: saves the address (Admin > Subscribers). --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark py-20 text-center text-white lg:py-28" aria-labelledby="news-title">
    <img src="{{ asset('images/it/newsletter.webp') }}" alt="" loading="lazy" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-[#183448]/40" aria-hidden="true"></div>
    <div class="container-x" id="newsletter">
        <h2 id="news-title" class="!font-sans !text-3xl !font-normal uppercase text-white lg:!text-[2.1875rem]">Stay Connected on special offers</h2>
        <p class="mt-3 !font-sans !font-normal text-xl">Subscribe to Our Newsletter Today!</p>
        @if(session('subscribed'))
            <p class="mt-8 text-lg font-bold" role="status">Thank you, you are on the list.</p>
        @else
            <form method="POST" action="{{ route('subscribe') }}" class="mx-auto mt-8 flex max-w-[660px] flex-col gap-3 sm:flex-row">
                @csrf
                <input type="text" name="contact_url" tabindex="-1" autocomplete="off" class="absolute -left-[9999px]" aria-hidden="true">
                <label for="news-email" class="sr-only">Email address</label>
                <input id="news-email" type="email" name="email" required maxlength="190" placeholder="Enter your email address" class="min-h-14 flex-1 bg-[#f7f7f7] px-3 text-base text-[#222]">
                <button type="submit" class="btn btn-primary !min-h-14 min-w-48 !text-xl">Subscribe</button>
            </form>
            @error('email', 'newsletter')<p class="mt-2 font-bold text-brand-gold">{{ $message }}</p>@enderror
            <p class="mx-auto mt-3 max-w-xl text-xs text-white/90">We will use your email to send travel offers. You can unsubscribe at any time. <a class="underline" href="{{ route('privacy') }}">Privacy Policy</a></p>
        @endif
    </div>
</section>
