@extends('layouts.app')
@section('flush_footer', '1')

@section('content')
@include('partials.page-header', ['heroImage' => \App\Models\Media::byStem('it-hero-contact')?->path, 'quiz' => true, 'title' => 'Enjoy a Secured Vacation', 'lead' => 'We’re here to make your Italy journey smooth, inspiring, and truly unforgettable.', 'crumbs' => [['Home', route('home')], [$page->title, null]]])
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = $tel ? ($site['phone_display'] ?: $site['phone']) : '+00 000 000 0000 [PLACEHOLDER]';
    $emailShown = $site['email'] ?? '' ?: 'hello@example.com [PLACEHOLDER]';
    $addressShown = $site['address'] ?? '' ?: '123 Sample Street, City, Country [PLACEHOLDER: head office address]';
@endphp
<div class="container-x py-12 sm:py-16">
    <div class="grid gap-10 lg:grid-cols-[1fr_28rem] lg:items-start">
        <aside class="space-y-6">
            <h2 class="!font-sans !text-2xl !font-bold text-brand-navy">We’re Here to Help You Explore Italy</h2>
            <p class="max-w-md text-sm">Have questions about one of our packages or need assistance with bookings? Our team of travel experts is here to help you every step of the way.</p>
            <h3 class="!font-sans !text-xl !font-bold uppercase text-brand-navy">Get in Touch with Us</h3>
            <ul class="space-y-5">
                <li class="flex gap-4"><x-icon name="pin" class="mt-1 h-6 w-6 shrink-0 text-brand-red-dark"/><div><p class="font-bold text-brand-navy">Head Office</p><p class="text-ink-soft">{{ $addressShown }}</p></div></li>
                <li class="flex gap-4"><x-icon name="mail" class="mt-1 h-6 w-6 shrink-0 text-brand-red-dark"/><div><p class="font-bold text-brand-navy">Customer Support Email:</p>@if(!empty($site['email']))<a class="text-ink-soft underline" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>@else<p class="text-ink-soft">{{ $emailShown }}</p>@endif</div></li>
                <li class="flex gap-4"><x-icon name="phone" class="mt-1 h-6 w-6 shrink-0 text-brand-red-dark"/><div><p class="font-bold text-brand-navy">Phone:</p>@if($tel)<a class="text-ink-soft underline" href="tel:{{ $tel }}">{{ $phoneShown }}</a>@else<p class="text-ink-soft">{{ $phoneShown }}</p>@endif</div></li>
                <li class="flex gap-4"><x-icon name="clock" class="mt-1 h-6 w-6 shrink-0 text-brand-red-dark"/><div><p class="font-bold text-brand-navy">Operating Hours:</p>
                    <ul class="text-ink-soft">
                        <li><b class="font-semibold">Monday – Friday:</b> 9:00 AM – 7:00 PM (NZT)</li>
                        <li><b class="font-semibold">Saturday:</b> 10:00 AM – 4:00 PM</li>
                        <li><b class="font-semibold">Sunday:</b> Closed (Available via email)</li>
                    </ul></div></li>
            </ul>
            @if(!empty($site['facebook_url']) || !empty($site['instagram_url']))
                <h3 class="!font-sans !text-xl !font-bold uppercase text-brand-navy">Connect with Us</h3>
                <div class="flex gap-3 text-sm font-bold">
                    @if(!empty($site['facebook_url']))<a class="underline" href="{{ $site['facebook_url'] }}" rel="noopener" target="_blank">Facebook</a>@endif
                    @if(!empty($site['instagram_url']))<a class="underline" href="{{ $site['instagram_url'] }}" rel="noopener" target="_blank">Instagram</a>@endif
                </div>
            @endif
        </aside>

        <div>
            <div class="bg-brand-navy-dark p-2 pt-7">
                <h3 class="text-center !font-sans !text-2xl !font-normal uppercase text-white">Send Us a Message</h3>
                <p class="mx-auto mb-5 mt-2 max-w-sm text-center text-xs text-white">Fill out the quick form below and one of our Travel Experts will respond within 24 hours.</p>
                <div class="bg-white p-4"><x-enquiry-form form-id="contact" form-name="contact" :extras="true" submit-label="Submit"/></div>
            </div>
        </div>
    </div>
</div>
@include('partials.sections.banner')
@include('partials.it.reviews')
@include('partials.it.payments')
@include('partials.sections.partners')
@include('partials.it.guide')
@include('partials.it.cta')
@endsection
