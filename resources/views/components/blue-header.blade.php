@props(['title', 'subtitle' => '', 'role' => 'user', 'active' => 'home', 'managedUser' => null])

@php
    $routes = [
        'home' => $role === 'support' ? route('support.dashboard') : route('user.dashboard'),
        'meds' => $role === 'support' ? route('support.medications') : route('user.medications'),
        'appts' => $role === 'support' ? route('support.appointments') : route('user.appointments'),
    ];
@endphp

<div x-data="{ scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 40)"
     class="sticky top-0 z-50 w-full bg-[#3063E6] flex flex-col sm:flex-row justify-between items-start sm:items-center transition-all duration-300 ease-in-out px-6 md:px-10 lg:px-16"
     :class="scrolled ? 'pt-4 pb-4 shadow-md' : 'pt-8 pb-6 shadow-none'">
    
    <!-- Title -->
    <div class="transition-all duration-300" :class="scrolled ? 'mb-0' : 'mb-0 sm:mb-0'">
        <h1 class="text-white font-bold transition-all duration-300" :class="scrolled ? 'text-2xl' : 'text-3xl mb-1'">{{ $title }}</h1>
        
        <div class="overflow-hidden transition-all duration-300 ease-in-out"
             :class="scrolled ? 'max-h-0 opacity-0' : 'max-h-24 opacity-100'">
            @if($subtitle)
                <p class="text-white text-base font-normal">{{ $subtitle }}</p>
            @endif
            @if($managedUser)
                <p class="text-blue-200 text-sm font-medium mt-1">Managing: {{ $managedUser->name }}</p>
            @endif
        </div>
    </div>

    <!-- Desktop Navigation Pills -->
    <div class="transition-transform duration-300 origin-right" :class="scrolled ? 'scale-90' : 'scale-100'">
        <x-top-nav :role="$role" :active="$active" />
    </div>
</div>
