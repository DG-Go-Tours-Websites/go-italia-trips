@props(['package', 'booked' => false])
{{-- Card photo badges copied from goitaliatrips.com: a gold "Only X left" bar on top and, on the home coach row only,
     a coral "N people booked today" label at the bottom. Values per tour in Admin > Packages (blank = hidden). --}}
@if($package->time_left)
    <span class="absolute inset-x-2.5 top-2.5 flex items-center justify-center bg-[#EFC16D] px-4 py-1.5 text-sm font-medium leading-5 text-[#001C25]">Only {{ $package->time_left }} left</span>
@endif
@if($booked && $package->booked_today)
    <span class="absolute inset-x-5 bottom-5 flex items-center rounded-lg bg-[#BA5949] px-3 py-1.5 text-sm font-medium leading-5 text-white">{{ $package->booked_today }} people booked today</span>
@endif
