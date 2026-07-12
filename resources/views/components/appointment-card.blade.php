@props(['appointment', 'role' => 'user', 'color' => 'blue'])

@php
    $bgColor = $color === 'blue' ? 'bg-[#F8FAFC]' : 'bg-slate-50';
    $borderClass = $color === 'blue' ? 'border-2 border-blue-100' : 'border-2 border-slate-200';
@endphp

<div x-data="{ expanded: false }" class="{{ $bgColor }} {{ $borderClass }} rounded-2xl shadow-sm overflow-hidden mb-4">
    {{-- Collapsed Row --}}
    <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white border border-slate-200 text-slate-600 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </div>
            <div>
                <h4 class="text-slate-900 font-bold text-xl">{{ $appointment->provider->name ?? 'Unknown Provider' }}</h4>
                <p class="text-slate-700 text-base font-medium">{{ $appointment->provider->specialty ?? 'General' }}</p>
                <p class="text-slate-500 text-base mt-1">{{ $appointment->date->format('M d, Y') }} • {{ $appointment->time }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            @if($role === 'support')
                @if($appointment->status === 'upcoming')
                    <button @click="expanded = !expanded" class="flex-1 md:flex-none md:w-32 h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-normal rounded-xl shadow-sm transition">View</button>
                    <button class="flex-1 md:flex-none md:w-32 h-12 bg-[#DE0A0A] hover:bg-red-700 text-white font-normal rounded-xl shadow-sm transition">Cancel</button>
                @else
                    <button @click="expanded = !expanded" class="w-full md:w-32 h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-normal rounded-xl shadow-sm transition">View</button>
                @endif
            @else
                {{-- User Role --}}
                <button @click="expanded = !expanded"
                        class="w-full md:w-32 h-12 font-normal rounded-xl shadow-sm transition flex items-center justify-center gap-2"
                        :class="expanded ? 'bg-slate-200 text-slate-700' : 'bg-[#3063E6] hover:bg-blue-700 text-white'">
                    <span x-text="expanded ? 'Close' : 'View'"></span>
                </button>
            @endif
        </div>
    </div>

    {{-- Expandable Detail Panel --}}
    <div x-show="expanded" x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         style="display: none;"
         class="border-t border-slate-200 px-5 pb-5 pt-4 bg-white">
        
        <div class="flex flex-col gap-3">
            @if($appointment->provider->location ?? false)
            <div class="flex items-start gap-3 text-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span class="text-base font-medium">{{ $appointment->provider->location }}</span>
            </div>
            @endif

            <div class="flex items-start gap-3 text-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span class="text-base font-medium">{{ $appointment->date->format('l, F j, Y') }} at {{ $appointment->time }}</span>
            </div>

            @if($appointment->notes)
            <div class="flex items-start gap-3 text-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
                <span class="text-base">{{ $appointment->notes }}</span>
            </div>
            @endif

            {{-- Status badge --}}
            <div class="mt-1">
                @if($appointment->status === 'upcoming')
                    <span class="inline-block bg-blue-100 text-[#3063E6] text-sm font-bold px-3 py-1 rounded-full">Upcoming</span>
                @elseif($appointment->status === 'completed')
                    <span class="inline-block bg-green-100 text-[#1FA84A] text-sm font-bold px-3 py-1 rounded-full">Completed</span>
                @else
                    <span class="inline-block bg-red-100 text-[#DE0A0A] text-sm font-bold px-3 py-1 rounded-full">Cancelled</span>
                @endif
            </div>
        </div>
    </div>
</div>
