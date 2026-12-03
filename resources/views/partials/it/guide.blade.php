{{-- 13. TRAVEL GUIDE --}}
@php $posts = $posts ?? \App\Models\Post::published()->take(3)->get(); @endphp
@if($posts->isNotEmpty())
<section class="py-16 sm:py-24" aria-labelledby="guide-title">
    <div class="container-x">
        <h2 id="guide-title" class="text-center !font-sans !font-normal uppercase text-brand-navy">Explore Our Travel Guide</h2>
        <ul class="mx-auto mt-10 grid max-w-5xl gap-6 md:grid-cols-3">
            @foreach($posts->take(3) as $post)
                <li class="flex flex-col bg-white shadow-card">
                    @if($post->image)<x-picture :path="$post->image" sizes="(min-width: 768px) 20rem, 100vw" class="aspect-[3/2] w-full object-cover"/>@endif
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs uppercase text-brand-navy">{{ $post->category }} &middot; {{ $post->published_at?->format('F j, Y') }}</p>
                        <h3 class="mt-3 flex-1 !font-sans !text-base !font-bold text-brand-navy">{{ $post->title }}</h3>
                        <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 text-sm font-bold uppercase text-brand-navy">Read More &rarr;</a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
