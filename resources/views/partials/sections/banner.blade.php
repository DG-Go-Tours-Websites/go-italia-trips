{{-- Counters band (figures as published on the source site: confirm) Phones: all four boxes in one row, smaller type. --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark py-20 text-center text-white lg:pb-32 lg:pt-32" aria-labelledby="adv-title">
    <img src="{{ asset('images/it/counters.webp') }}" alt="" loading="lazy" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-[#183448]/60" aria-hidden="true"></div>
    <div class="container-x">
        <svg viewBox="0 0 100 100" class="mx-auto size-28" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" aria-hidden="true"><circle cx="50" cy="50" r="23"/><path d="M50 6v10M50 84v10M6 50h10M84 50h10M19 19l7 7M74 74l7 7M19 81l7-7M74 26l7-7"/></svg>
        <h2 id="adv-title" class="mx-auto mt-12 max-w-2xl !font-sans !text-3xl !font-normal leading-tight text-white lg:!text-[2.5rem]">Embark on Your Next Adventure – Book Your Dream Tour Today!</h2>
        <dl class="mx-auto mt-12 grid max-w-[815px] grid-cols-4 gap-2 sm:gap-5">
            @foreach([[214, 'Italy Locations'], [149, 'Private Tours'], [12, 'Personal Advisors'], [7, 'Days Support']] as [$n, $l])
                <div class="flex flex-col-reverse justify-center rounded-xl border border-white px-1 py-4 sm:min-h-44 sm:rounded-2xl sm:border-2 sm:px-3 sm:py-5"><dt class="mx-auto mt-2 max-w-28 text-[11px] leading-tight sm:mt-5 sm:text-lg {{ $n === 7 ? '' : 'uppercase' }}">{{ $l }}</dt><dd class="text-3xl font-bold sm:text-5xl" data-count-to="{{ $n }}">{{ $n }}</dd></div>
            @endforeach
        </dl>
        <button type="button" class="btn btn-primary mt-10 min-w-80 !min-h-16 !text-xl !font-bold" @click="$store.modal.show()">Get Quote Now!</button>
    </div>
</section>
