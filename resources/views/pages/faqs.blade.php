@extends('layouts.app')
@section('flush_footer', '1')

@section('content')
@include('partials.page-header', ['heroImage' => \App\Models\Media::byStem('it-about-1')?->path, 'quiz' => true, 'title' => 'Frequently asked questions', 'lead' => 'Quick answers about our tours, quotes and planning.', 'crumbs' => [['Home', route('home')], ['About Us', route('about')], ['FAQs', null]]])

<section class="bg-brand-cream py-14 sm:py-20" aria-label="Frequently asked questions">
    <div class="container-x max-w-3xl">
        @if($faqs->isEmpty())
            <p class="text-center text-lg text-ink-soft">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
        @else
            @php $groups = [1 => 'General Information', 4 => 'Booking & Payments', 9 => 'Tours & Itineraries', 14 => 'Travel Requirements', 18 => 'On Tour']; @endphp
            @foreach($faqs as $faq)
                @if(isset($groups[$loop->iteration]))<h2 class="mb-3 mt-8 first:mt-0 !font-sans !text-base !font-bold uppercase">{{ $groups[$loop->iteration] }}</h2>@endif
                <details class="group mb-2 border border-brand-custard bg-white" @if($loop->first) open @endif>
                    <summary class="flex list-none items-center justify-between gap-4 px-4 py-3 text-sm font-bold text-brand-navy group-open:text-brand-red">
                        <span>{{ $loop->iteration }}. {{ $faq->question }}</span>
                        <span class="grid size-5 shrink-0 place-items-center rounded-full bg-brand-gold text-white group-open:rotate-45 group-open:bg-brand-red" aria-hidden="true">+</span>
                    </summary>
                    <p class="px-6 pb-5 text-sm">{{ $faq->answer }}</p>
                </details>
            @endforeach
        @endif

        <div class="mt-12 rounded-[var(--radius-card)] bg-brand-custard-light p-8 text-center">
            <p class="font-display text-2xl text-brand-navy sm:text-3xl">Still have a question?</p>
            <p class="mt-2 text-ink-soft">Ask us anything or request a free, no-obligation quote.</p>
            <p class="mt-5 flex flex-wrap justify-center gap-3">
                <x-button @click="$store.modal.show()">Ask us a question</x-button>
                <x-button :href="route('contact')" variant="outline">Contact us</x-button>
            </p>
        </div>
    </div>
</section>
@include('partials.sections.banner')
@include('partials.it.reviews')
@include('partials.it.payments')
@include('partials.sections.partners')
@include('partials.it.cta')
@endsection
