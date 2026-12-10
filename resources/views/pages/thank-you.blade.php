@extends('layouts.app')

@section('solid_header', '1')
@section('content')
<section class="py-20 bg-brand-cream">
    <div class="container-x max-w-2xl text-center">
        <span class="mx-auto grid place-items-center w-16 h-16 rounded-full bg-brand-gold text-brand-navy"><x-icon name="check" class="w-9 h-9"/></span>
        <h1 class="text-4xl sm:text-5xl mt-5">Thank You</h1>
        <p class="mt-4 text-lg">Congratulations on taking your first step to your dream vacation to Italy.</p>
        <p class="mt-8"><x-button :href="route('home')">Back To Homepage</x-button></p>
    </div>
</section>

{{-- Ads conversion hook: fires once, only straight after a real submission. Attach the Google Ads conversion to this event in GTM. --}}
@if(!empty($done) && !empty($done['id']))
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'enquiry_thank_you', form_name: @json($done['form']), package_name: @json($done['package']), enquiry_id: @json($done['id']) });
    </script>
@endif
@endsection
