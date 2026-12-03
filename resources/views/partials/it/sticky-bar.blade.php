{{-- Fixed bottom bar, shown after scrolling past the hero --}}
@if(!empty($site['phone']))
<div x-data="{ show: false }" x-init="show = window.scrollY > 600" @scroll.window.passive="show = window.scrollY > 600" x-show="show" x-cloak x-transition.opacity
     class="fixed inset-x-0 bottom-0 z-30 border-t border-black/10 bg-brand-cream shadow-[0_-4px_20px_rgb(0_0_0/0.12)]">
    <div class="container-x flex items-center justify-center gap-4 py-2 text-brand-navy sm:justify-between">
        <p class="hidden text-lg sm:block">Consult with our Travel Specialists at</p>
        <a href="tel:{{ $site['phone'] }}" class="flex items-center gap-3 text-lg font-bold text-brand-red sm:text-2xl"><x-icon name="phone" class="h-5 w-5"/>{{ $site['phone_display'] ?: $site['phone'] }}</a>
        <button type="button" class="btn btn-primary btn-sm !text-base uppercase" @click="$store.modal.show()">Request a Quote <x-icon name="arrow-right" class="h-4 w-4"/></button>
    </div>
</div>
<div class="h-16" aria-hidden="true"></div>
@endif
