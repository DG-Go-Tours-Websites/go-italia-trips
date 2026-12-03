{{-- Params: $title, $text, $button --}}
<div class="mx-auto mt-14 max-w-2xl border border-brand-custard bg-brand-cream px-6 py-8 text-center">
    <h2 class="!font-sans !text-2xl !font-bold text-brand-navy">{{ $title }}</h2>
    <p class="mx-auto mt-3 max-w-md text-sm">{{ $text }}</p>
    <button type="button" class="btn mt-5 bg-brand-navy-soft px-10 text-white hover:bg-brand-navy" @click="$store.modal.show()">{{ $button }}</button>
</div>
