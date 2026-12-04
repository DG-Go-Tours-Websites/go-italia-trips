@extends('layouts.app')
@section('flush_footer', '1')

@section('content')
@include('partials.page-header', ['title' => $page->title, 'crumbs' => [['Home', route('home')], [$page->title, null]]])
<div class="container-x py-12">
    <div class="prose-ggt">{!! $content !!}</div>
    <p class="mt-8 text-sm text-ink-soft">Version {{ \App\Models\Setting::get('terms_version', config('brand.terms_version')) }}</p>
</div>
{{-- the sections goitaliatrips.com shows under its Terms and Privacy pages --}}
@include('partials.sections.banner')
@include('partials.it.reviews')
@include('partials.it.payments')
@include('partials.sections.partners')
@include('partials.it.guide')
@include('partials.it.cta')
@endsection
