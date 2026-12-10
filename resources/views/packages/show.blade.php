@extends('layouts.app')

@php $lcpMedia = \App\Models\Media::forPath($package->images->first()?->path); @endphp
@if($lcpMedia)
    @push('head')
        {{-- the first gallery photo is the largest thing above the fold: start fetching it straight away --}}
        <link rel="preload" as="image" href="{{ $lcpMedia->url(1280) }}" imagesrcset="{{ $lcpMedia->srcset() }}" imagesizes="(min-width: 1024px) 46rem, 100vw" fetchpriority="high">
    @endpush
@endif

@section('flush_footer', '1')
@section('content')
{{-- Tour page, laid out like goitaliatrips.com/package/{tour}/ --}}
@include('partials.it-hero', ['heroImage' => $package->coverPath(), 'title' => $package->title, 'lead' => trim(strip_tags(html_entity_decode((string) $package->description))) ?: $package->summary, 'highlight' => null, 'variant' => 'tour', 'trust' => true, 'quiz' => false,
    'crumbs' => [['Home', route('home')], ['Packages', route('packages.index')], [$package->title, null]]])

<dl class="grid gap-6 bg-brand-navy-dark py-6 text-center text-white sm:grid-cols-3">
    @foreach([['clock', 'Duration', ($package->nights + 1).' Days / '.$package->nights.' Nights Tour'],
        ['document', 'Price', $package->price_from ? '$'.number_format((float) $package->price_from) : $package->priceLabel()],
        $package->booked_today ? ['users', 'People going', $package->booked_today.'+ Booked'] : ['pin', 'Tour style', $package->tourType->name]] as [$ic, $label, $value])
        <div class="{{ $loop->first ? '' : 'sm:border-l sm:border-white/20' }}">
            <x-icon :name="$ic" class="mx-auto h-8 w-8"/>
            <dt class="mt-2 font-bold uppercase">{{ $label }}</dt>
            <dd class="mt-2 text-brand-gold">{{ $value }}</dd>
        </div>
    @endforeach
</dl>

@php
    $days = collect($package->itinerary ?? []);
    $highlights = $package->highlightItems();
    $map = $package->images->first(fn ($i) => str_starts_with((string) $i->alt, 'Route map')) ?? $package->images->skip(1)->first();
    // as on goitaliatrips.com the Overnights tab shows the Accommodations text
    $tabs = array_filter(['details' => $days->isNotEmpty() ? 'Itinerary Details' : null, 'highlights' => $highlights ? 'Tour Highlights' : null, 'overnights' => filled($package->accommodations) ? 'Overnights' : null,
        'includes' => $package->inclusions || $package->exclusions ? 'Package Includes' : null, 'map' => $map ? 'Map' : null]);
@endphp
<section class="py-12 sm:py-16" aria-labelledby="itinerary-title" x-data="{ tab: '{{ array_key_first($tabs) }}' }">
    <div class="container-x max-w-6xl">
        <h2 id="itinerary-title" class="text-center !font-sans !font-bold uppercase text-black"><span class="block text-lg font-normal">Package</span>Itinerary</h2>
        <div class="mt-10 flex flex-wrap gap-1" role="tablist">
            @foreach($tabs as $key => $label)
                <button type="button" role="tab" class="flex-1 whitespace-nowrap px-4 py-3 text-xs font-medium uppercase transition" :aria-selected="tab === '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'bg-brand-gold text-brand-navy-dark' : 'bg-brand-red text-white'" @click="tab = '{{ $key }}'">{{ $label }}</button>
            @endforeach
        </div>

        <div x-show="tab === 'details'" class="mt-10">
            <h3 class="!font-sans !text-2xl !font-normal text-brand-navy">Itinerary Details</h3>
            <ol class="mt-6">
                @foreach($days as $day)
                    @php [$prefix, $name] = array_pad(explode(': ', $day['title'] ?? '', 2), 2, null); $paras = array_filter(array_map('trim', preg_split('/\R/', (string) ($day['body'] ?? '')))); @endphp
                    <li class="grid gap-4 pb-6 sm:grid-cols-[5rem_1fr] [content-visibility:auto] [contain-intrinsic-size:auto_26rem]">
                        <p class="text-sm sm:pt-5">Day {{ $loop->iteration }}</p>
                        <div class="grid gap-6 border-brand-navy-dark sm:border-l-2 sm:pl-8 {{ ! empty($day['image']) ? 'lg:grid-cols-[24rem_1fr]' : '' }}">
                            @if(! empty($day['image']))<x-picture :path="$day['image']" sizes="(min-width: 1024px) 24rem, 100vw" class="aspect-[8/5] w-full self-start object-cover"/>@endif
                            <div>
                                <h4 class="!font-sans text-lg font-normal uppercase">{{ $name ?? $prefix }}</h4>
                                @foreach($paras as $para)<p class="mt-3 max-w-xl text-sm">{{ $para }}</p>@endforeach
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div x-show="tab === 'highlights'" x-cloak class="mt-10">
            <h3 class="!font-sans !text-2xl !font-normal text-brand-navy">Tour Highlights</h3>
            {{-- one accordion per day, the first open, as on the source --}}
            <div class="mt-6 space-y-2" x-data="{ open: 0 }">
                @foreach($highlights as $h)
                    @php $lines = array_filter(array_map('trim', preg_split('/\R/', (string) $h['text']))); @endphp
                    <div class="border border-black/10 bg-white">
                        <h4><button type="button" class="flex w-full items-center justify-between gap-4 px-4 py-3 text-left !font-sans font-bold text-brand-navy" :aria-expanded="open === {{ $loop->index }}" @click="open = open === {{ $loop->index }} ? null : {{ $loop->index }}">
                            {{ $h['title'] }}<x-icon name="chevron-down" class="h-5 w-5 shrink-0 transition" ::class="open === {{ $loop->index }} && 'rotate-180'"/></button></h4>
                        <div x-show="open === {{ $loop->index }}" @if(! $loop->first) x-cloak @endif class="flex gap-4 px-4 pb-4">
                            @if($h['image'])<x-picture :path="$h['image']" sizes="8rem" class="h-24 w-32 shrink-0 object-cover"/>@endif
                            @if(count($lines) > 1)<ul class="list-disc space-y-1 pl-5 text-sm">@foreach($lines as $l)<li>{{ $l }}</li>@endforeach</ul>@elseif($lines)<p class="text-sm">{{ reset($lines) }}</p>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div x-show="tab === 'overnights'" x-cloak class="mt-10">
            <h3 class="!font-sans !text-2xl !font-normal text-brand-navy">Accommodations</h3>
            <div class="prose-ggt mt-6 text-sm">{!! $package->accommodations !!}</div>
        </div>

        <div x-show="tab === 'includes'" x-cloak class="mt-10 grid gap-8 md:grid-cols-2">
            @foreach([['Package Includes', $package->inclusions, 'check'], ['Not included', $package->exclusions, 'x']] as [$label, $items, $ic])
                @if($items)<div><h3 class="!font-sans !text-2xl !font-normal text-brand-navy">{{ $label }}</h3>
                    <ul class="mt-4 space-y-2 text-sm">@foreach($items as $i)
                        {{-- a line starting with ## is a sub-heading, e.g. "## Experiences & Activities" --}}
                        @if(str_starts_with($i, '## '))<li class="pt-4 font-bold text-brand-navy">{{ substr($i, 3) }}</li>
                        @else<li class="flex gap-2"><x-icon :name="$ic" class="mt-0.5 h-4 w-4 shrink-0 text-brand-red"/>{{ $i }}</li>@endif
                    @endforeach</ul></div>@endif
            @endforeach
        </div>

        @if($map)
            <div x-show="tab === 'map'" x-cloak class="mt-10"><x-picture :path="$map->path" :alt="$map->alt" sizes="(min-width: 1024px) 40rem, 100vw" class="mx-auto w-full max-w-2xl"/></div>
        @endif

        @if($package->is_sample)<p class="mt-8 border-2 border-brand-gold bg-brand-cream p-4 font-bold">SAMPLE package: itinerary, inclusions and pricing are placeholders and will be replaced.</p>@endif
    </div>
</section>

@if($package->faqs->isNotEmpty())
    <section class="pb-16" aria-labelledby="pfaq"><div class="container-x max-w-3xl">
        <h2 id="pfaq" class="!font-sans text-2xl">Questions about this trip</h2>
        <div class="mt-4 space-y-3">@foreach($package->faqs as $f)<x-faq-item :question="$f->question">{{ $f->answer }}</x-faq-item>@endforeach</div>
    </div></section>
@endif

<section class="bg-brand-navy-dark py-12 sm:py-16" aria-labelledby="enquire-title" id="enquire">
    <div class="container-x">
        <div class="bg-brand-cream px-4 py-10 sm:px-8">
            <div class="mx-auto max-w-xl">
                <h2 id="enquire-title" class="text-center !font-sans !text-3xl !font-normal uppercase text-brand-navy-dark">Enquire Now</h2>
                <p class="mt-2 text-center text-sm">Check availability and start your booking…</p>
                <div class="mt-6"><x-enquiry-form form-id="package-quote" form-name="package_quote" :package="$package" :extras="true"/></div>
                <button type="button" class="btn btn-outline mt-4 w-full"
                    @click="$store.modal.show({form:'package_question', packageId: {{ $package->id }}, title:'Ask us a question', subtitle: @js($package->title)})">Ask Us a Question</button>
            </div>
        </div>
    </div>
</section>

@include('partials.it.reviews')
@include('partials.sections.partners')
@include('partials.it.payments')
@include('partials.it.guide')
@include('partials.it.cta')
@endsection
