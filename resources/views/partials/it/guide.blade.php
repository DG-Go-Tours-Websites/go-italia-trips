{{-- "Explore Our Travel Guide". Phones/small tablets: swipe carousel with arrows + dots (data-carousel="md"); 3 columns from md up --}}
@php $posts = $posts ?? \App\Models\Post::published()->take(3)->get(); @endphp
@if($posts->isNotEmpty())
<section class="py-16 lg:py-24" aria-labelledby="guide-title">
    <div class="container-x">
        <h2 id="guide-title" class="text-center !font-sans !text-3xl !font-normal uppercase text-brand-navy lg:!text-[2.5rem]">Explore Our Travel Guide</h2>
        <ul class="-mx-4 mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-6 pt-2 [scrollbar-width:none] md:mx-auto md:mt-14 md:grid md:max-w-[1140px] md:grid-cols-3 md:gap-8 md:overflow-visible md:p-0 [&::-webkit-scrollbar]:hidden" data-carousel="md">
            @foreach($posts->take(3) as $post)
                <li class="relative flex w-[85%] shrink-0 snap-center flex-col bg-white shadow-card sm:w-[calc(50%-0.5rem)] md:w-auto">
                    @if($post->image)<x-picture :path="$post->image" sizes="(min-width: 768px) 360px, 100vw" class="aspect-[3/2] w-full object-cover"/>@endif
                    <div class="flex flex-1 flex-col p-8">
                        <p class="text-xs text-black/60"><span class="uppercase">{{ $post->category }}</span> <span class="mx-2">|</span> {{ $post->published_at?->format('F j, Y') }}</p>
                        <h3 class="mt-5 flex-1 !font-sans !text-xl !font-bold leading-snug text-brand-navy">{{ $post->title }}</h3>
                        <a href="{{ route('blog.show', $post->slug) }}" class="mt-8 border-t border-black/10 pt-6 text-sm font-bold uppercase text-brand-navy">Read More &rarr;<span class="sr-only">: {{ $post->title }}</span></a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
