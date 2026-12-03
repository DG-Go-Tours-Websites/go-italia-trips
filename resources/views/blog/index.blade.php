@extends('layouts.app')
@section('flush_footer', '1')

@section('content')
@include('partials.page-header', ['quiz' => true, 'title' => 'Blog', 'lead' => 'Explore travel tips, destination guides, and inspiration for your Italian journey.', 'crumbs' => [['Home', route('home')], ['Travel guides', null]]])
<div class="container-x py-12 sm:py-16">
    <ul class="mx-auto grid max-w-5xl gap-6 md:grid-cols-3">
        @forelse($posts as $post)
            <li class="flex flex-col bg-white shadow-card">
                @if($post->image)<a href="{{ route('blog.show', $post->slug) }}" tabindex="-1" aria-hidden="true"><x-picture :path="$post->image" sizes="(min-width: 768px) 20rem, 100vw" class="aspect-[7/4] w-full object-cover"/></a>@endif
                <div class="flex flex-1 flex-col p-5">
                    <p class="text-xs uppercase text-black/60">{{ $post->category }} | {{ $post->published_at->format('F j, Y') }}</p>
                    <h2 class="mt-3 flex-1 !font-sans !text-base !font-bold text-brand-navy"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-6 text-xs font-bold uppercase text-brand-navy">Read More &rarr;<span class="sr-only">: {{ $post->title }}</span></a>
                </div>
            </li>
        @empty
            <li>No posts yet.</li>
        @endforelse
    </ul>
    <div class="mt-10">{{ $posts->links() }}</div>
</div>
@include('partials.sections.banner')
@include('partials.it.reviews')
@include('partials.it.payments')
@include('partials.sections.partners')
@include('partials.it.cta')
@endsection
