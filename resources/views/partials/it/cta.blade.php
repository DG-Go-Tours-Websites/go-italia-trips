{{-- Closing call to action --}}
<section class="bg-brand-cream py-14 text-center text-brand-navy lg:py-20" aria-labelledby="cta-title">
    <div class="container-x">
        <h2 id="cta-title" class="!font-text !text-xl !font-light lg:!text-2xl">Request your custom quote today and start planning your dream trip!</h2>
        <button type="button" class="btn btn-primary mt-8 !text-xl uppercase" @click="$store.modal.show()">Request a Quote</button>
        @if(!empty($site['phone']))
            <p class="mt-8 text-xl">Consult with our Travel Specialists at</p>
            <a href="tel:{{ $site['phone'] }}" class="mt-4 inline-flex items-center gap-5 text-3xl lg:text-4xl"><x-icon name="phone" class="h-8 w-8"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>
        @endif
    </div>
</section>
