{{-- 8. COUNTERS (figures as published on the source site: confirm) --}}
<section class="relative isolate overflow-hidden py-20 text-center text-white" aria-labelledby="adv-title">
    @if($img = \App\Models\Media::byStem('it-site-como'))<x-picture :path="$img->path" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/60" aria-hidden="true"></div>
    <div class="container-x">
        <h2 id="adv-title" class="mx-auto max-w-2xl !font-sans !text-3xl !font-normal text-white">Embark on Your Next Adventure – Book Your Dream Tour Today!</h2>
        <dl class="mx-auto mt-10 grid max-w-2xl grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach([[214, 'Italy Locations'], [149, 'Private Tours'], [12, 'Personal Advisors'], [7, 'Days Support']] as [$n, $l])
                <div class="flex flex-col-reverse rounded-lg border border-white px-2 py-5"><dt class="mt-2 text-xs uppercase">{{ $l }}</dt><dd class="text-4xl font-bold" data-count-to="{{ $n }}">{{ $n }}</dd></div>
            @endforeach
        </dl>
        <x-button class="mt-8 min-w-60" @click="$store.modal.show()">Get Quote Now!</x-button>
    </div>
</section>

