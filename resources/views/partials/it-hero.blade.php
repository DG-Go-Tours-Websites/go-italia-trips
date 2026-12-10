{{-- Inner-page hero as on goitaliatrips.com: centred headline over a photo, red highlight box, quiz underneath.
     Params: $title (page h1), optional $trust (tour page trust boxes), optional $highlight (red box), $lead, $heroImage (media path), $crumbs ([label, url|null]), $quiz (default true). --}}
@php
    $heroImage = ($heroImage ?? null) ?: \App\Models\Media::byStem('it-site-venice')?->path;
    $quiz = $quiz ?? true;
    $green = ($variant ?? null) === 'green';
@endphp
<section class="relative isolate overflow-hidden bg-brand-navy-dark text-center text-white">
    @if($heroImage)<x-picture :path="$heroImage" priority sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 {{ $green ? 'bg-brand-navy/80' : 'bg-black/45' }}" aria-hidden="true"></div>
    <div class="container-x py-10 sm:py-14">
        @if(!empty($crumbs))
            <nav aria-label="Breadcrumb" class="mb-4 text-xs text-white/85">
                <ol class="flex flex-wrap justify-center gap-x-2">
                    @foreach($crumbs as [$label, $url])
                        <li>@if($url)<a class="underline underline-offset-2 hover:text-brand-gold" href="{{ $url }}">{{ $label }}</a> <span aria-hidden="true">/</span>@else<span aria-current="page">{{ $label }}</span>@endif</li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <h1 class="mx-auto max-w-4xl {{ $green ? 'text-4xl sm:text-5xl' : (($variant ?? null) === 'tour' ? '!font-sans !text-3xl !font-bold' : '!font-sans text-3xl !font-black uppercase sm:text-[2.5rem]') }}">{{ $title }}
            @if(!empty($highlight))<span class="mx-auto mt-3 block w-fit rounded-md bg-brand-red px-4 py-1.5 text-2xl sm:text-3xl">{{ $highlight }}</span>@endif</h1>
        @if(!empty($lead))<p class="mx-auto mt-4 max-w-2xl font-semibold {{ ($variant ?? null) === 'tour' ? 'text-sm' : 'text-lg' }}">{{ $lead }}</p>@endif
        @if(!empty($trust))
            {{-- tour pages: the three trust boxes from goitaliatrips.com --}}
            <ul class="mx-auto mt-6 grid max-w-3xl gap-3 text-left text-sm sm:grid-cols-3">
                @foreach([['Trusted by', '10,000+', 'Luxury Travelers'], ['Rated', '4.9/5', 'on Google & Trip Advisor'], ['Tailored Adventure', 'for Over', '10 Years']] as [$a, $b, $c])
                    <li class="flex items-center gap-3 rounded-md border border-white/30 bg-white/10 px-4 py-3 backdrop-blur-[5px]"><img src="{{ asset('images/it/trust-faces@2x.png') }}" alt="" width="44" height="20" class="shrink-0"><span class="font-semibold leading-snug">{{ $a }} <span class="text-[#EFC16D]">{{ $b }}</span><br>{{ $c }}</span></li>
                @endforeach
            </ul>
        @endif
        @if($quiz)
            <p class="mx-auto mt-5 max-w-xl font-bold leading-snug">Complete The Survey Below For<br>Exclusive Access To Our Top Package Deals</p>
            <div class="quiz-light mx-auto mt-4 max-w-2xl text-left"><x-hero-quiz/></div>
        @endif
    </div>
</section>
