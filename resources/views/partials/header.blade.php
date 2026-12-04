@php
    $navTypes = \App\Models\TourType::active()->get(['id', 'name', 'slug', 'summary', 'image']);
    // Packages per tour type for the Tours mega menu (4 each)
    $navPackages = \App\Models\Package::published()->get(['id', 'title', 'slug', 'nights', 'tour_type_id'])->groupBy('tour_type_id');
    // Destinations and Travel styles mega menus (image cards)
    $navDestinations = \App\Models\Destination::active()->get(['id', 'name', 'slug', 'tagline', 'summary', 'image']);
    // By Cities menu: the six cities goitaliatrips.com shows, in its order (3 per column: Rome, Venice, Florence | Milan, Naples, Verona)
    $menuOrder = ['rome', 'venice', 'florence', 'milan', 'naples', 'verona'];
    $menuCities = $navDestinations->whereIn('slug', $menuOrder)->sortBy(fn ($d) => array_search($d->slug, $menuOrder))
        ->concat($navDestinations->whereNotIn('slug', $menuOrder))->take(6)->values();
    $navStyles = \App\Models\TravelStyle::active()->get(['id', 'name', 'slug', 'tagline', 'summary', 'image']);
    $aboutLinks = [
        ['about', 'About Us', 'Who we are and how we plan your trip', 'it-site-story'],
        ['team', 'Meet Our Team', 'The people behind your journey', 'it-site-florence'],
        ['testimonials', 'Testimonials', 'What travelers say about us', 'it-site-venice'],
        ['faqs', 'FAQs', 'Answers to common questions', 'it-site-como'],
    ];
    $aboutMedia = \App\Models\Media::query()->where(function ($q) use ($aboutLinks) {
        foreach ($aboutLinks as $l) { $q->orWhere('path', 'like', 'media/'.$l[3].'-%'); }
    })->get();
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    // Pages that start on a light background keep a solid bar (@section('solid_header', '1'))
    // as on the source site: only the home page header is see-through
    $solid = ! request()->routeIs('home') || \Illuminate\Support\Facades\View::hasSection('solid_header');
@endphp
{{-- Fixed on every page; shrinks to 75px once scrolled, as on the source (sizes in app.css) --}}
<header class="site-header fixed inset-x-0 top-0 z-40 transition-colors duration-500 {{ $solid ? 'is-solid is-inner bg-brand-cream text-brand-navy' : '' }}"
        x-data="{ mobile: false, menu: null, scrolled: false,
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24"
        @if($solid) :class="scrolled && 'is-shrunk shadow-[0_2px_10px_rgb(0_0_0/0.08)]'"
        @else :class="[scrolled && 'is-shrunk shadow-[0_2px_10px_rgb(0_0_0/0.08)]', scrolled || mobile ? 'is-solid bg-brand-cream text-brand-navy' : 'bg-gradient-to-b from-black/35 to-transparent text-white']" @endif>
    <div class="site-bar container-x flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display font-extrabold text-xl leading-none" aria-label="{{ $site['brand_name'] }}">
            @if($logo)
                <img src="{{ $logo->url(min(480, max($logo->widths))) }}" alt="{{ $site['brand_name'] }}" width="{{ $logo->width }}" height="{{ $logo->height }}" class="site-logo w-auto">
            @elseif($solid)
                <x-logo-mark :light="false" class="site-logo w-auto"/>
            @else
                {{-- white logo over the hero, colour logo once the header turns cream --}}
                <x-logo-mark class="site-logo w-auto" x-show="!(scrolled || mobile)"/>
                <x-logo-mark :light="false" class="site-logo w-auto" x-show="scrolled || mobile" x-cloak/>
            @endif
        </a>

        <nav class="main-nav font-nav hidden lg:flex items-center gap-3 whitespace-nowrap text-[0.78rem] uppercase xl:text-base" aria-label="Main">
            <a data-home href="{{ route('home') }}" class="py-2" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>

            @php
                $services = [['self-drive', 'Self-Drive Tours', 'Freedom to follow your own road', 'Choose the freedom of the open road, the ease of a coach tour, or the comfort of a professional driver.', 'Explore Self-Drive'],
                    ['coach-tours', 'Coach Tours', 'Italy made easy, together', 'See Italy’s iconic cities and scenic landscapes by coach, with expert guides and every detail arranged.', 'Explore Coach Tours'],
                    ['chauffeur-driven', 'Chauffeur-Driven Tours', 'Sit back and enjoy the journey', 'Travel in comfort with a professional driver, thoughtfully planned routes, and local support along the way.', 'Explore Chauffeur Tours']];
                $mt = $navTypes->keyBy('slug');
                // Full-width cream band under the header, content on the 1380px grid
                $panel = 'mega-panel absolute inset-x-0 top-full whitespace-normal bg-brand-cream text-left normal-case text-[#222] shadow-[0_30px_50px_-25px_rgb(0_0_0/0.45)] before:absolute before:inset-x-0 before:-top-9 before:h-9';
                $box = 'mx-auto grid w-[min(1380px,100%-2rem)] grid-cols-[33.5%_1fr]';
                $left = 'relative isolate flex flex-col items-start bg-brand-navy-dark px-6 pb-10 text-white xl:px-[45px]';
                $title = 'mt-5 font-display text-3xl font-medium leading-none xl:text-[46px]';
                $eyebrow = 'flex items-center gap-2.5 font-sans text-xs font-medium uppercase leading-none tracking-[1.2px] text-brand-gold before:h-px before:w-10 before:bg-linear-to-r before:from-transparent before:to-[#d4af37]';
                $menuBtn = 'btn btn-primary !rounded-[3px] !font-sans !normal-case !tracking-[1px]';
                $chevron = 'sr-only focus-visible:not-sr-only';
            @endphp
            {{-- SERVICES --}}
            <div @mouseenter="hover('tours')" @mouseleave="menu === 'tours' && (menu = null)">
                <span class="inline-flex items-center">
                    <a href="{{ route('packages.index') }}" data-caret class="py-2 uppercase" :class="menu === 'tours' && 'is-open'" @if(request()->routeIs('packages.*', 'tours.*')) aria-current="page" @endif>Services</a>
                    <button type="button" class="{{ $chevron }}" :aria-expanded="menu === 'tours'" aria-controls="mega-tours" aria-label="Show the services menu" @click="menu = menu === 'tours' ? null : 'tours'"><x-icon name="chevron-down" class="w-3 h-3"/></button>
                </span>
                <div id="mega-tours" x-show="menu === 'tours'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="{{ $box }}">
                        <div class="{{ $left }} pt-[50px]">
                            <img src="{{ asset('images/it/menu-panel-coast.webp') }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-30">
                            <p class="{{ $eyebrow }}">Discover Italy</p>
                            <p class="{{ $title }}">Travel Italy Your Way</p>
                            <p class="mt-[30px] font-sans text-lg font-medium leading-5 text-[#ffe6b7]">Three ways to make the journey yours.</p>
                            <p class="mt-[35px] font-sans text-sm leading-6 xl:text-base">Choose the freedom of the open road, the ease of a coach tour, or the comfort of a professional driver. Every journey is thoughtfully planned by people who know Italy.</p>
                        </div>
                        <div class="pb-[30px] pl-4 pt-[15px] xl:pl-[31px]">
                            <p class="font-sans text-base leading-4 text-[#727472]">Choose the travel style that feels right for you.</p>
                            <div class="mt-[21px] grid max-w-[867px] grid-cols-3 gap-[21px]">
                                @foreach($services as [$slug, $name, $sub, $text, $cta])
                                    @continue(! isset($mt[$slug]))
                                    <div class="flex flex-col border border-black/10 bg-white/40">
                                        @if($mt[$slug]->image)<x-picture :path="$mt[$slug]->image" sizes="18rem" class="h-40 w-full object-cover"/>@endif
                                        <div class="flex flex-1 flex-col px-2.5 pb-[14px] pt-4">
                                            <p class="font-display text-lg font-medium leading-7 text-[#8c121b] xl:text-xl">{{ $name }}</p>
                                            <p class="mt-5 font-sans text-sm leading-tight text-brand-navy">{{ $sub }}</p>
                                            <p class="mt-5 min-h-[90px] flex-1 font-sans text-sm leading-[21px] text-[#373837]">{{ $text }}</p>
                                            <a href="{{ route('tours.show', $slug) }}" class="{{ $menuBtn }} mt-3 !h-[34px] !min-h-0 w-full !p-0 !text-xs whitespace-nowrap xl:!text-sm" @click="menu = null">{{ $cta }} <x-icon name="arrow-right" class="h-3.5 w-3.5"/></a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BY CITIES --}}
            <div @mouseenter="hover('destinations')" @mouseleave="menu === 'destinations' && (menu = null)">
                <span class="inline-flex items-center">
                    <a data-caret href="{{ route('destinations.index') }}" class="py-2 uppercase" :class="menu === 'destinations' && 'is-open'" @if(request()->routeIs('destinations.*')) aria-current="page" @endif>By Cities</a>
                    <button type="button" class="{{ $chevron }}" :aria-expanded="menu === 'destinations'" aria-controls="mega-destinations" aria-label="Show the cities menu" @click="menu = menu === 'destinations' ? null : 'destinations'"><x-icon name="chevron-down" class="w-3 h-3"/></button>
                </span>
                <div id="mega-destinations" x-show="menu === 'destinations'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="{{ $box }}">
                        <div class="{{ $left }} pt-[50px]">
                            <img src="{{ asset('images/it/menu-panel-coast.webp') }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-30">
                            <p class="{{ $eyebrow }}">Explore</p>
                            <p class="{{ $title }}">Find Your Italian Escape</p>
                            <p class="mt-[30px] font-sans text-base font-medium leading-5">Iconic cities. Unforgettable journeys.</p>
                            <p class="mt-[35px] font-sans text-sm leading-[21px]">Explore Italy’s iconic cities and countryside with thoughtfully planned tours and local expertise.</p>
                            <a href="{{ route('destinations.index') }}" class="{{ $menuBtn }} mt-[21px] !min-h-0 !px-2.5 !py-2.5 !text-[15px] !font-semibold" @click="menu = null">View More Cities <x-icon name="arrow-right" class="h-4 w-4"/></a>
                        </div>
                        <div class="pb-[30px] pl-4 pt-[15px] xl:pl-[31px]">
                            <div class="grid max-w-[867px] grid-flow-col grid-cols-2 grid-rows-3 gap-x-[21px] gap-y-5">
                                @foreach($menuCities as $d)
                                    <a href="{{ route('destinations.show', $d->slug) }}" class="group flex h-[102px] items-center gap-[15px] border border-[#e3d9c8] bg-white" @click="menu = null">
                                        {{-- the source menu uses its own city photos; other cities fall back to their page photo --}}
                                        @if(is_file(public_path('images/it/menu-city-'.$d->slug.'.webp')))
                                            <img src="{{ asset('images/it/menu-city-'.$d->slug.'.webp') }}" alt="" loading="lazy" width="181" height="100" class="h-[100px] w-[34%] shrink-0 object-cover xl:w-[181px]">
                                        @elseif($d->image)
                                            <x-picture :path="$d->image" sizes="12rem" class="h-[100px] w-[34%] shrink-0 object-cover xl:w-[181px]"/>
                                        @endif
                                        <span class="min-w-0 pr-2">
                                            <span class="mt-2 block font-playfair text-xl font-semibold leading-[30px] text-[#8c121b] group-hover:underline xl:text-[25px]">{{ $d->name }}</span>
                                            <span class="mt-[3px] block font-sans text-[13px] leading-[19.5px] text-[#000502]">{{ $d->tagline }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="mt-[30px] max-w-[867px] text-right"><a href="{{ route('destinations.index') }}" class="{{ $menuBtn }} !h-[45px] !px-[15px] !text-[15px]" @click="menu = null">View More Cities <x-icon name="arrow-right" class="h-4 w-4"/></a></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TRAVELER TYPES --}}
            <div @mouseenter="hover('styles')" @mouseleave="menu === 'styles' && (menu = null)">
                <span class="inline-flex items-center">
                    <a data-caret href="{{ route('travel-styles.index') }}" class="py-2 uppercase" :class="menu === 'styles' && 'is-open'" @if(request()->routeIs('travel-styles.*')) aria-current="page" @endif>Traveler Types</a>
                    <button type="button" class="{{ $chevron }}" :aria-expanded="menu === 'styles'" aria-controls="mega-styles" aria-label="Show the traveler types menu" @click="menu = menu === 'styles' ? null : 'styles'"><x-icon name="chevron-down" class="w-3 h-3"/></button>
                </span>
                <div id="mega-styles" x-show="menu === 'styles'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="mx-auto grid w-[min(1390px,100%-2rem)] grid-cols-[30%_1fr] xl:translate-x-[5px]">
                        <div class="{{ $left }} justify-center py-10 xl:!px-[30px]">
                            <img src="{{ asset('images/it/menu-panel-yacht.webp') }}" alt="" loading="lazy" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-25">
                            <p class="{{ $eyebrow }} !text-sm !font-normal">Find your travel style</p>
                            <p class="mt-[22px] font-display text-3xl font-medium leading-none xl:text-[40px]">Italy, Made For You</p>
                            <p class="mt-5 font-sans text-base font-medium leading-5">Find the trip that fits you.</p>
                            <p class="mt-[35px] font-sans text-sm leading-6 xl:text-base">Planning a romantic escape, family adventure, first visit, or food-filled getaway? Discover an Italian journey shaped around your travel style.</p>
                            <a href="{{ route('travel-styles.index') }}" class="mt-10 inline-flex items-center gap-2 font-sans text-[15px] font-semibold uppercase tracking-[1px]" @click="menu = null">Explore traveler types <x-icon name="arrow-right" class="h-4 w-4"/></a>
                        </div>
                        <div class="grid grid-cols-3">
                            @foreach($navStyles->take(6) as $st)
                                @php
                                    $icon = ['couples' => 'heart', 'families' => 'family', 'first-time-italy-visitors' => 'pin', 'food-and-wine-lovers' => 'utensils'][$st->slug] ?? 'handshake';
                                @endphp
                                <a href="{{ route('travel-styles.show', $st->slug) }}" class="block min-h-[258px] border-b border-r border-[#e3ddd0] bg-[#f5f1e8] p-5 hover:bg-white" @click="menu = null">
                                    <span class="grid size-[42px] place-items-center rounded-full border border-[#01572a]" aria-hidden="true"><img src="{{ asset('images/it/menu-icon-'.$icon.'.svg') }}" alt="" width="20" height="20" loading="lazy" class="size-5"></span>
                                    <span class="mt-[15px] block font-playfair text-lg font-semibold leading-6 text-[#01572a] xl:text-xl">{{ $st->slug === 'first-time-italy-visitors' ? 'First-Times Italy Visitor' : $st->name }}</span>
                                    <span class="mt-[18px] flex items-center gap-2.5 font-sans text-xs font-medium uppercase leading-tight tracking-[1.2px] text-[#181e2e]/70 before:h-px before:w-10 before:shrink-0 before:bg-linear-to-r before:from-transparent before:to-[#d4af37]">{{ $st->tagline }}</span>
                                    <span class="mt-[27px] block font-sans text-[13px] leading-[1.3] text-[#1f2535]/70">{{ $st->summary }}</span>
                                    <span class="mt-5 inline-flex items-center gap-2 font-sans text-xs font-semibold uppercase tracking-[1px] text-brand-red">Explore <x-icon name="arrow-right" class="h-3.5 w-3.5"/></span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('faqs') }}" class="py-2">FAQ</a>

            {{-- ABOUT US --}}
            <div @mouseenter="hover('about')" @mouseleave="menu === 'about' && (menu = null)">
                <button type="button" data-caret class="py-2 uppercase" @if(request()->routeIs('about', 'team', 'testimonials', 'blog.*')) aria-current="page" @endif :class="menu === 'about' && 'is-open'" :aria-expanded="menu === 'about'" aria-controls="mega-about" @click="menu = menu === 'about' ? null : 'about'">About Us</button>
                <div id="mega-about" x-show="menu === 'about'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="mx-auto grid w-[min(1380px,100%-2rem)] grid-cols-4 gap-5 px-0 pb-[60px] pt-[30px] xl:gap-10 xl:px-5">
                        @foreach([['about', 'About Us', 'Choosing the right travel company makes all the difference between an ordinary trip and a lifetime experience.', 'about'],
                            ['team', 'Meet The Team', 'Behind every unforgettable journey is a passionate team. Get to know the travel experts who turn your trip into a once-in-a-lifetime experience.', 'team'],
                            ['testimonials', 'Testimonials', 'Hear from travelers whose ordinary trips became extraordinary experiences — all thanks to choosing the right travel company.', 'testimonials'],
                            ['blog.index', 'Blogs', 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel. Discover how the right planning makes all the difference.', 'blogs']] as [$r, $label, $desc, $img])
                            <a href="{{ route($r) }}" class="group block" @click="menu = null">
                                <img src="{{ asset('images/it/menu-'.$img.'.webp') }}" alt="" loading="lazy" width="308" height="150" class="h-[150px] w-full object-cover">
                                <span class="mt-5 block font-sans text-lg font-semibold uppercase leading-6 text-brand-red group-hover:underline">{{ $label }}</span>
                                <span class="mt-5 block text-sm leading-[21px] text-[#000502]">{{ $desc }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('contact') }}" class="py-2">Contact Us</a>
        </nav>

        <button type="button" class="lg:hidden flex shrink-0 items-center gap-2 rounded-full border-2 border-current py-1.5 pl-4 pr-3 text-xs font-extrabold uppercase tracking-[0.14em]" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    {{-- Mobile menu: accordion mega menu (Tours with photos, About Us with photos) --}}
    <nav id="mobile-menu" class="lg:hidden border-t border-brand-custard bg-white text-brand-navy" x-show="mobile" x-cloak aria-label="Mobile"
         x-data="{ sec: 'tours' }">
        <div class="container-x max-h-[calc(100svh-4.5rem)] overflow-y-auto py-3 font-bold">
            <a class="block border-b border-brand-custard py-3.5 text-sm uppercase tracking-wider" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            {{-- TOURS --}}
            <div class="border-b border-brand-custard">
                <button type="button" class="flex w-full items-center justify-between py-3.5 text-sm uppercase tracking-wider" :aria-expanded="sec === 'tours'" aria-controls="m-tours" @click="sec = sec === 'tours' ? null : 'tours'">
                    Tours <span class="inline-flex transition" :class="sec === 'tours' && 'rotate-180'"><x-icon name="chevron-down" class="size-5"/></span>
                </button>
                <div id="m-tours" x-show="sec === 'tours'" x-transition.opacity class="space-y-3 pb-4">
                    @foreach($navTypes as $t)
                        <a href="{{ route('tours.show', $t->slug) }}" class="flex items-center gap-4 rounded-xl border border-brand-custard p-2.5" @click="mobile = false">
                            <span class="block size-20 shrink-0 overflow-hidden rounded-lg bg-brand-custard">
                                @if($t->image)<x-picture :path="$t->image" sizes="6rem" class="h-full w-full object-cover"/>@endif
                            </span>
                            <span class="min-w-0">
                                <span class="block font-display text-xl font-semibold leading-tight">{{ $t->name }}</span>
                                @if($t->summary)<span class="mt-1 line-clamp-2 block text-sm font-normal text-ink-soft">{{ $t->summary }}</span>@endif
                            </span>
                        </a>
                    @endforeach
                    <a href="{{ route('packages.index') }}" class="flex items-center justify-between rounded-xl bg-brand-custard-light px-4 py-3 text-sm uppercase tracking-wider text-brand-red-dark" @click="mobile = false">All packages <x-icon name="arrow-right" class="size-4"/></a>
                </div>
            </div>

            {{-- DESTINATIONS and TRAVEL STYLES --}}
            @foreach([['m-destinations', 'Destinations', $navDestinations, 'destinations.show', route('destinations.index'), 'View More Cities'], ['m-styles', 'Travel Styles', $navStyles, 'travel-styles.show', route('travel-styles.index'), 'Explore Traveler Types']] as [$mid, $label, $items, $itemRoute, $allUrl, $allLabel])
                @continue($items->isEmpty())
                <div class="border-b border-brand-custard">
                    <button type="button" class="flex w-full items-center justify-between py-3.5 text-sm uppercase tracking-wider" :aria-expanded="sec === '{{ $mid }}'" aria-controls="{{ $mid }}" @click="sec = sec === '{{ $mid }}' ? null : '{{ $mid }}'">
                        {{ $label }} <span class="inline-flex transition" :class="sec === '{{ $mid }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-5"/></span>
                    </button>
                    <div id="{{ $mid }}" x-show="sec === '{{ $mid }}'" x-cloak x-transition.opacity class="pb-4">
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($items as $it)
                                <a href="{{ route($itemRoute, $it->slug) }}" class="block min-w-0" @click="mobile = false">
                                    <span class="block aspect-[4/3] overflow-hidden rounded-xl bg-brand-custard">@if($it->image)<x-picture :path="$it->image" sizes="12rem" class="h-full w-full object-cover"/>@endif</span>
                                    <span class="mt-2 block font-display text-lg font-semibold leading-tight">{{ $it->name }}</span>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ $allUrl }}" class="mt-3 flex items-center justify-between rounded-xl bg-brand-custard-light px-4 py-3 text-sm uppercase tracking-wider text-brand-red-dark" @click="mobile = false">{{ $allLabel }} <x-icon name="arrow-right" class="size-4"/></a>
                    </div>
                </div>
            @endforeach

            {{-- ABOUT US --}}
            <div class="border-b border-brand-custard">
                <button type="button" class="flex w-full items-center justify-between py-3.5 text-sm uppercase tracking-wider" :aria-expanded="sec === 'about'" aria-controls="m-about" @click="sec = sec === 'about' ? null : 'about'">
                    About Us <span class="inline-flex transition" :class="sec === 'about' && 'rotate-180'"><x-icon name="chevron-down" class="size-5"/></span>
                </button>
                <div id="m-about" x-show="sec === 'about'" x-transition.opacity class="grid grid-cols-2 gap-3 pb-4">
                    @foreach($aboutLinks as [$r, $label, $desc, $stem])
                        @php $img = $aboutMedia->first(fn ($m) => str_starts_with($m->path, 'media/'.$stem.'-')); @endphp
                        <a href="{{ route($r) }}" class="block min-w-0" @click="mobile = false">
                            <span class="block aspect-[4/3] overflow-hidden rounded-xl bg-brand-custard">@if($img)<x-picture :path="$img->path" sizes="12rem" class="h-full w-full object-cover"/>@endif</span>
                            <span class="mt-2 block font-display text-lg font-semibold leading-tight">{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <a class="block border-b border-brand-custard py-3.5 text-sm uppercase tracking-wider" href="{{ route('contact') }}">Contact Us</a>
            {{-- as in the goitaliatrips.com mobile drawer: featured tour, contact details, two buttons --}}
            @php $drawerTour = \App\Models\Package::published()->where('slug', 'grand-sicily')->first(); @endphp
            @if($drawerTour)
                <a href="{{ route('packages.show', $drawerTour->slug) }}" class="mt-4 flex items-center gap-4 rounded-xl border border-brand-custard p-2.5" @click="mobile = false">
                    <span class="block size-20 shrink-0 overflow-hidden rounded-lg bg-brand-custard">@if($drawerTour->coverPath())<x-picture :path="$drawerTour->coverPath()" sizes="6rem" class="h-full w-full object-cover"/>@endif</span>
                    <span class="min-w-0">
                        <span class="block text-base leading-tight">{{ $drawerTour->title }}</span>
                        <span class="mt-1 block text-sm font-normal">From @if($drawerTour->price_was)<s>${{ number_format((float) $drawerTour->price_was) }}</s>@endif ${{ number_format((float) $drawerTour->price_from) }}</span>
                        <span class="mt-1 block text-xs uppercase text-brand-red-dark">More Info...</span>
                    </span>
                </a>
            @endif
            <div class="mt-4 space-y-2 text-sm font-normal">
                @if($site['email'] ?? null)<a class="flex items-center gap-2" href="mailto:{{ $site['email'] }}"><x-icon name="mail" class="size-4"/>{{ $site['email'] }}</a>@endif
                @if($site['phone'] ?? null)<a class="flex items-center gap-2" href="tel:{{ $site['phone'] }}"><x-icon name="phone" class="size-4"/>{{ ($site['phone_display'] ?? '') ?: $site['phone'] }}</a>@endif
            </div>
            <button type="button" class="btn btn-primary mt-4 w-full" @click="mobile = false; $store.modal.show({form:'package_quote', title:'Get Instant Quote'})">Get Instant Quote</button>
            <button type="button" class="btn btn-outline mt-2 w-full" @click="mobile = false; $store.modal.show({form:'package_question', title:'Ask Us A Question'})">Ask Us A Question</button>
        </div>
    </nav>
</header>
@if($solid)<div class="site-spacer" aria-hidden="true"></div>@endif
