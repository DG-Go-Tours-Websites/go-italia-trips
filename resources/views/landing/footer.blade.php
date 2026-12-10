{{-- Slim footer of the goitaliatrips.com ads landing pages --}}
@php $socials = array_filter(['Facebook' => $site['facebook_url'] ?? '', 'Instagram' => $site['instagram_url'] ?? '']); @endphp
<footer class="bg-brand-navy-dark py-8 text-white">
    <div class="container-x flex flex-col items-center justify-between gap-4 sm:flex-row">
        <a href="{{ route('home') }}" aria-label="{{ $site['brand_name'] }}"><img src="{{ asset('images/it/white-logo.webp') }}" alt="" width="975" height="256" loading="lazy" class="h-10 w-auto"></a>
        <p class="text-sm">&copy; {{ now()->year }} Go Italia Trips. All rights reserved.</p>
        @if($socials)
            <ul class="flex gap-3">
                @foreach($socials as $label => $url)
                    <li><a href="{{ $url }}" target="_blank" rel="noopener" class="grid size-9 place-items-center rounded-full bg-white/10 text-sm font-bold hover:bg-brand-red" aria-label="{{ $label }}">{{ $label === 'Facebook' ? 'f' : 'ig' }}</a></li>
                @endforeach
            </ul>
        @endif
        <p class="text-xs"><a href="{{ route('privacy') }}" class="underline">Privacy Policy</a> · <a href="{{ route('terms') }}" class="underline">Terms</a></p>
    </div>
</footer>
