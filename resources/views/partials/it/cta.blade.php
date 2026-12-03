{{-- 14. CALL TO ACTION --}}
<section class="bg-brand-cream py-14 text-center text-brand-navy" aria-labelledby="cta-title">
    <div class="container-x">
        <h2 id="cta-title" class="!font-sans !text-lg !font-normal">Request your custom quote today and start planning your dream trip!</h2>
        <x-button class="mt-6" @click="$store.modal.show()">REQUEST A QUOTE</x-button>
        @if(!empty($site['phone']))
            <p class="mt-6">Consult with our Travel Specialists at</p>
            <a href="tel:{{ $site['phone'] }}" class="mt-3 inline-flex items-center gap-3 text-3xl"><x-icon name="phone" class="h-7 w-7"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>
        @endif
    </div>
</section>
