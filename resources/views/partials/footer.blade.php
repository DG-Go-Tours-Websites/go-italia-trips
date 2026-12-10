{{-- Footer as on goitaliatrips.com: contact details, pages, logo + text, green bottom bar. Phones: tighter spacing, Pages links in 2 columns, smaller logo. --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<footer class="bg-white text-[#222] {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x grid gap-8 py-10 sm:gap-10 sm:py-14 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_2fr]">
        <ul class="space-y-4 sm:space-y-5">
            @if($tel)<li><p class="flex items-center gap-2 text-lg font-bold text-brand-navy"><x-icon name="phone" class="h-4 w-4"/>Call Now</p><a href="tel:{{ $tel }}" class="mt-1 block pl-6 text-sm">{{ $site['phone_display'] ?: $site['phone'] }}</a></li>@endif
            @if(!empty($site['email']))<li><p class="flex items-center gap-2 text-lg font-bold text-brand-navy"><x-icon name="mail" class="h-4 w-4"/>Email</p><a href="mailto:{{ $site['email'] }}" class="mt-1 block break-all pl-6 text-sm">{{ $site['email'] }}</a></li>@endif
            @if(!empty($site['address']))<li><p class="flex items-center gap-2 text-lg font-bold text-brand-navy"><x-icon name="pin" class="h-4 w-4"/>Address</p><p class="mt-1 pl-6 text-sm sm:max-w-56">{{ $site['address'] }}</p></li>@endif
        </ul>
        <nav aria-label="Pages">
            <p class="text-lg font-bold text-brand-navy">Pages</p>
            <ul class="mt-3 grid grid-cols-2 gap-x-6 gap-y-2 text-sm sm:mt-4 sm:block sm:space-y-2">
                @foreach([['about', 'About Us'], ['blog.index', 'Blogs'], ['contact', 'Contact Us'], ['terms', 'Terms And Conditions'], ['privacy', 'Privacy Policy'], ['faqs', 'FAQs']] as [$r, $label])
                    <li><a class="hover:text-brand-red" href="{{ route($r) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div class="sm:col-span-2 lg:col-span-1">
            <x-logo-mark :light="false" class="h-11 w-auto sm:h-14"/>
            <p class="mt-3 max-w-xl text-[13px] leading-snug sm:mt-4 sm:text-sm sm:leading-normal">{{ $site['footer_text'] }}</p>
        </div>
    </div>
    <div class="bg-brand-navy-soft text-sm text-white">
        <div class="container-x flex flex-col items-center justify-between gap-2 py-4 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $site['company_name'] }}. All rights reserved.</p>
            @php $socials = array_filter(['Facebook' => $site['facebook_url'] ?? '', 'Instagram' => $site['instagram_url'] ?? '', 'YouTube' => $site['youtube_url'] ?? '']); @endphp
            <ul class="flex gap-5">
                @foreach($socials as $name => $url)<li><a class="hover:text-brand-gold" rel="noopener" target="_blank" href="{{ $url }}">{{ $name }}</a></li>@endforeach
                <li><a class="hover:text-brand-gold" href="{{ route('credits') }}">Photo credits</a></li>
            </ul>
        </div>
    </div>
</footer>
