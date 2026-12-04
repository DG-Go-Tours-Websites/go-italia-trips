{{-- Slim header of the goitaliatrips.com ads landing pages: phone, email, ENQUIRE, white logo. The source shows info@ here (tommy@ elsewhere). --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<header class="absolute inset-x-0 top-0 z-40 text-white">
    <div class="container-x flex flex-wrap items-center justify-between gap-4 py-4">
        <a href="{{ route('home') }}" aria-label="{{ $site['brand_name'] }}"><img src="{{ asset('images/it/white-logo.webp') }}" alt="{{ $site['brand_name'] }}" width="975" height="256" class="h-12 w-auto sm:h-14"></a>
        <div class="flex flex-wrap items-center gap-4 text-sm sm:gap-6">
            @if($tel)<a href="tel:{{ $tel }}" class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4"/>{{ ($site['phone_display'] ?? '') ?: '+1 346 553 1303' }}</a>@endif
            <a href="mailto:info@goitaliatrips.com" class="hidden items-center gap-2 sm:flex"><x-icon name="mail" class="h-4 w-4"/>info@goitaliatrips.com</a>
            <button type="button" class="btn btn-primary btn-sm" @click="$store.modal.show()">ENQUIRE</button>
        </div>
    </div>
</header>
