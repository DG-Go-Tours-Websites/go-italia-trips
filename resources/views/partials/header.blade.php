@php
    $navTypes = \App\Models\TourType::active()->get(['id', 'name', 'slug', 'summary', 'image']);
    // Packages per tour type for the Tours mega menu (4 each)
    $navPackages = \App\Models\Package::published()->get(['id', 'title', 'slug', 'nights', 'tour_type_id'])->groupBy('tour_type_id');
    // Destinations and Travel styles mega menus (image cards)
    $navDestinations = \App\Models\Destination::active()->get(['id', 'name', 'slug', 'tagline', 'summary', 'image']);
    $navStyles = \App\Models\TravelStyle::active()->get(['id', 'name', 'slug', 'tagline', 'image']);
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
<header class="{{ $solid ? 'sticky' : 'fixed inset-x-0' }} top-0 z-40 border-b transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $solid ? 'true' : 'false' }},
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        @if(! $solid) x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" @endif
        :class="scrolled || mobile || menu ? 'bg-brand-cream border-brand-custard text-brand-navy shadow-sm' : 'bg-transparent border-transparent text-white'">
    <div class="container-x flex items-center justify-between gap-4 transition-[padding] duration-300 {{ $solid ? 'py-4' : '' }}"
         @if(! $solid) :class="scrolled ? 'py-3' : 'py-5 lg:py-7'" @endif>
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display font-extrabold text-xl leading-none" aria-label="{{ $site['brand_name'] }}">
            @if($logo)
                <img src="{{ $logo->url(min(480, max($logo->widths))) }}" alt="{{ $site['brand_name'] }}" width="{{ $logo->width }}" height="{{ $logo->height }}" class="h-10 w-auto">
            @else
                {{-- white logo over the hero, colour logo once the header turns white --}}
                <x-logo-mark class="h-12 w-auto lg:h-[4.75rem]" x-show="!(scrolled || mobile || menu)"/>
                <x-logo-mark :light="false" class="h-12 w-auto lg:h-[4.75rem]" x-show="scrolled || mobile || menu" x-cloak/>
            @endif
        </a>

        <nav class="font-nav hidden lg:flex items-center gap-0.5 whitespace-nowrap font-medium text-[0.78rem] uppercase xl:gap-3 xl:text-base [&_[aria-current=page]]:text-brand-gold" aria-label="Main">
            <a href="{{ route('home') }}" class="px-2 py-2 xl:px-3 rounded-lg hover:bg-current/10" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>

            @php
                $stem = fn (string $s) => \App\Models\Media::byStem($s)?->path;
                $mt = $navTypes->keyBy('slug');
                $services = [['self-drive', 'Self-Drive Tours', 'Freedom to follow your own road', 'Choose the freedom of the open road, the ease of a coach tour, or the comfort of a professional driver.', 'Explore Self-Drive'],
                    ['coach-tours', 'Coach Tours', 'Italy made easy, together', 'See Italy’s iconic cities and scenic landscapes by coach, with expert guides and every detail arranged.', 'Explore Coach Tours'],
                    ['chauffeur-driven', 'Chauffeur-Driven Tours', 'Sit back and enjoy the journey', 'Travel in comfort with a professional driver, thoughtfully planned routes, and local support along the way.', 'Explore Chauffeur Tours']];
                $panel = 'absolute inset-x-0 top-full whitespace-normal px-4 text-sm normal-case tracking-normal before:absolute before:inset-x-0 before:-top-4 before:h-4';
                $box = 'mx-auto grid max-w-[1390px] bg-brand-cream text-[#222] shadow-[0_30px_60px_-20px_rgb(0_0_0/0.45)] lg:grid-cols-[20rem_1fr]';
            @endphp
            {{-- SERVICES --}}
            <div @mouseenter="hover('tours')" @mouseleave="menu === 'tours' && (menu = null)">
                <span class="inline-flex items-center uppercase">
                    <a href="{{ route('packages.index') }}" class="py-2 pl-2 pr-0.5 xl:pl-3" @if(request()->routeIs('packages.*', 'tours.*')) aria-current="page" @endif>Services</a>
                    <button type="button" class="py-2 pl-0.5 pr-2 xl:pr-3" :aria-expanded="menu === 'tours'" aria-controls="mega-tours" aria-label="Show the services menu" @click="menu = menu === 'tours' ? null : 'tours'"><x-icon name="chevron-down" class="w-3 h-3 opacity-0"/></button>
                </span>
                <div id="mega-tours" x-show="menu === 'tours'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="{{ $box }}">
                        <div class="relative isolate overflow-hidden bg-brand-navy p-8 text-white">
                            <p class="eyebrow text-brand-gold">Discover Italy</p>
                            <p class="mt-4 font-display text-3xl leading-tight">Travel Italy Your Way</p>
                            <p class="mt-4">Three ways to make the journey yours.</p>
                            <p class="mt-4 text-xs text-white/85">Choose the freedom of the open road, the ease of a coach tour, or the comfort of a professional driver. Every journey is thoughtfully planned by people who know Italy.</p>
                            <a href="{{ route('packages.index') }}" class="mt-5 inline-block text-xs font-bold uppercase text-white underline">All packages</a>
                        </div>
                        <div class="p-5">
                            <p class="text-sm text-black/60">Choose the travel style that feels right for you.</p>
                            <div class="mt-3 grid grid-cols-3 gap-4">
                                @foreach($services as [$slug, $title, $sub, $text, $cta])
                                    @continue(! isset($mt[$slug]))
                                    <div class="flex flex-col border border-black/5 bg-white/40">
                                        @if($mt[$slug]->image)<x-picture :path="$mt[$slug]->image" sizes="20rem" class="aspect-[12/7] w-full object-cover"/>@endif
                                        <div class="flex flex-1 flex-col p-3">
                                            <p class="font-display text-lg text-brand-red-dark">{{ $title }}</p>
                                            <p class="mt-2 text-xs font-normal">{{ $sub }}</p>
                                            <p class="mt-3 flex-1 text-xs font-normal">{{ $text }}</p>
                                            <a href="{{ route('tours.show', $slug) }}" class="btn btn-primary btn-sm mt-4 w-full" @click="menu = null">{{ $cta }} <x-icon name="arrow-right" class="h-3.5 w-3.5"/></a>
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
                <span class="inline-flex items-center uppercase">
                    <a href="{{ route('destinations.index') }}" class="py-2 pl-2 pr-0.5 xl:pl-3" @if(request()->routeIs('destinations.*')) aria-current="page" @endif>By Cities</a>
                    <button type="button" class="py-2 pl-0.5 pr-2 xl:pr-3" :aria-expanded="menu === 'destinations'" aria-controls="mega-destinations" aria-label="Show the cities menu" @click="menu = menu === 'destinations' ? null : 'destinations'"><x-icon name="chevron-down" class="w-3 h-3 opacity-0"/></button>
                </span>
                <div id="mega-destinations" x-show="menu === 'destinations'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="{{ $box }}">
                        <div class="bg-brand-navy p-8 text-white">
                            <p class="eyebrow text-brand-gold">Explore</p>
                            <p class="mt-4 font-display text-3xl leading-tight">Find Your Italian Escape</p>
                            <p class="mt-4">Iconic cities. Unforgettable journeys.</p>
                            <p class="mt-4 text-xs text-white/85">Explore Italy’s iconic cities and countryside with thoughtfully planned tours and local expertise.</p>
                            <a href="{{ route('destinations.index') }}" class="btn btn-primary btn-sm mt-4">View More Cities <x-icon name="arrow-right" class="h-3.5 w-3.5"/></a>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-flow-col grid-cols-2 grid-rows-3 gap-3">
                                @foreach($navDestinations->take(6) as $d)
                                    <a href="{{ route('destinations.show', $d->slug) }}" class="flex items-center gap-3 border border-black/5 bg-white" @click="menu = null">
                                        @if($d->image)<x-picture :path="$d->image" sizes="8rem" class="h-16 w-28 shrink-0 object-cover"/>@endif
                                        <span><span class="block font-display text-lg text-brand-red-dark">{{ $d->name }}</span><span class="block text-xs font-normal">{{ $d->tagline }}</span></span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="mt-4 text-right"><a href="{{ route('destinations.index') }}" class="btn btn-primary btn-sm" @click="menu = null">View More Cities <x-icon name="arrow-right" class="h-3.5 w-3.5"/></a></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TRAVELER TYPES --}}
            <div @mouseenter="hover('styles')" @mouseleave="menu === 'styles' && (menu = null)">
                <span class="inline-flex items-center uppercase">
                    <a href="{{ route('travel-styles.index') }}" class="py-2 pl-2 pr-0.5 xl:pl-3" @if(request()->routeIs('travel-styles.*')) aria-current="page" @endif>Traveler Types</a>
                    <button type="button" class="py-2 pl-0.5 pr-2 xl:pr-3" :aria-expanded="menu === 'styles'" aria-controls="mega-styles" aria-label="Show the traveler types menu" @click="menu = menu === 'styles' ? null : 'styles'"><x-icon name="chevron-down" class="w-3 h-3 opacity-0"/></button>
                </span>
                <div id="mega-styles" x-show="menu === 'styles'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="{{ $box }}">
                        <div class="bg-brand-navy p-8 text-white">
                            <p class="eyebrow text-brand-gold">Find your travel style</p>
                            <p class="mt-4 font-display text-3xl leading-tight">Italy, Made For You</p>
                            <p class="mt-3">Find the trip that fits you.</p>
                            <p class="mt-4 text-xs text-white/85">Planning a romantic escape, family adventure, first visit, or food-filled getaway? Discover an Italian journey shaped around your travel style.</p>
                            <a href="{{ route('travel-styles.index') }}" class="mt-5 inline-block text-xs font-bold uppercase text-white" @click="menu = null">Explore traveler types &rarr;</a>
                        </div>
                        <div class="grid grid-cols-3">
                            @foreach($navStyles->take(6) as $st)
                                <a href="{{ route('travel-styles.show', $st->slug) }}" class="border-b border-r border-black/10 p-4 hover:bg-white" @click="menu = null">
                                    <span class="grid size-9 place-items-center rounded-full border border-brand-navy text-brand-navy" aria-hidden="true"><x-icon :name="['couples' => 'heart', 'families' => 'users', 'first-time-italy-visitors' => 'pin', 'food-and-wine-lovers' => 'glass', 'honeymooners' => 'heart', 'solo-travelers' => 'pin'][$st->slug] ?? 'star'" class="h-4 w-4"/></span>
                                    <span class="mt-3 block font-display text-base text-brand-navy-soft">{{ $st->name }}</span>
                                    <span class="mt-2 block text-[0.65rem] font-normal uppercase tracking-wider text-black/60">{{ $st->tagline }}</span>
                                    <span class="mt-3 block text-xs font-normal">{{ $st->summary }}</span>
                                    <span class="mt-3 block text-xs font-medium uppercase text-brand-red">Explore &rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('faqs') }}" class="px-2 py-2 xl:px-3">FAQ</a>

            {{-- ABOUT US --}}
            <div @mouseenter="hover('about')" @mouseleave="menu === 'about' && (menu = null)">
                <button type="button" class="inline-flex items-center gap-1 px-2 py-2 uppercase xl:px-3" :aria-expanded="menu === 'about'" aria-controls="mega-about" @click="menu = menu === 'about' ? null : 'about'">About Us <x-icon name="chevron-down" class="w-3 h-3 opacity-0"/></button>
                <div id="mega-about" x-show="menu === 'about'" x-cloak x-transition.opacity.duration.200ms class="{{ $panel }}">
                    <div class="mx-auto grid max-w-[1390px] grid-cols-4 gap-5 bg-brand-cream p-6 text-[#222] shadow-[0_30px_60px_-20px_rgb(0_0_0/0.45)]">
                        @foreach([['about', 'About Us', 'Choosing the right travel company makes all the difference between an ordinary trip and a lifetime experience.', 'it-site-story'],
                            ['team', 'Meet The Team', 'Behind every unforgettable journey is a passionate team. Get to know the travel experts who turn your trip into a once-in-a-lifetime experience.', 'it-site-florence'],
                            ['testimonials', 'Testimonials', 'Hear from travelers whose ordinary trips became extraordinary experiences, all thanks to choosing the right travel company.', 'it-site-venice'],
                            ['blog.index', 'Blogs', 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel. Discover how the right planning makes all the difference.', 'it-site-como']] as [$r, $label, $desc, $img])
                            <a href="{{ route($r) }}" class="group block" @click="menu = null">
                                @if($stem($img))<x-picture :path="$stem($img)" sizes="20rem" class="aspect-[2/1] w-full object-cover"/>@endif
                                <span class="mt-3 block text-base font-semibold uppercase text-brand-red group-hover:underline">{{ $label }}</span>
                                <span class="mt-2 block text-xs font-normal">{{ $desc }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('contact') }}" class="px-2 py-2 xl:px-3">Contact Us</a>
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
            <button type="button" class="btn btn-primary mt-4 w-full" @click="mobile = false; $store.modal.show()">Get a Free Quote</button>
        </div>
    </nav>
</header>
