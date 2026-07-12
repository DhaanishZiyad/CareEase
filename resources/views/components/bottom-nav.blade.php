@props(['role' => 'user', 'active' => 'home'])

@php
    $routes = [
        'home' => $role === 'support' ? route('support.dashboard') : route('user.dashboard'),
        'meds' => $role === 'support' ? route('support.medications') : route('user.medications'),
        'appts' => $role === 'support' ? route('support.appointments') : route('user.appointments'),
    ];
@endphp

<div class="sm:hidden fixed bottom-0 left-0 w-full bg-[#3063E6] flex justify-around items-center pt-4 pb-6 px-2 shadow-[0_-4px_10px_-1px_rgba(0,0,0,0.2)] z-50 border-t border-[#3063E6]">
    <!-- Home -->
    <a href="{{ $routes['home'] }}" class="flex flex-col items-center justify-center cursor-pointer {{ $active === 'home' ? '' : 'opacity-80 hover:opacity-100' }} transition w-16">
        @if($active === 'home')
            <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span class="text-[#3063E6] text-[10px] font-bold">Home</span>
            </div>
        @else
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
              <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            <span class="text-white text-[10px] font-medium">Home</span>
        @endif
    </a>

    <!-- Meds -->
    <a href="{{ $routes['meds'] }}" class="flex flex-col items-center justify-center cursor-pointer {{ $active === 'meds' ? '' : 'opacity-80 hover:opacity-100' }} transition w-16">
        @if($active === 'meds')
            <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 shadow-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#3063E6] mb-1">
                  <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                  <path d="m8.5 8.5 7 7"/>
                </svg>
                <span class="text-[#3063E6] text-[10px] font-bold">Meds</span>
            </div>
        @else
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white mb-1">
              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
              <path d="m8.5 8.5 7 7"/>
            </svg>
            <span class="text-white text-[10px] font-medium">Meds</span>
        @endif
    </a>

    <!-- Appts -->
    <a href="{{ $routes['appts'] }}" class="flex flex-col items-center justify-center cursor-pointer {{ $active === 'appts' ? '' : 'opacity-80 hover:opacity-100' }} transition w-16">
        @if($active === 'appts')
            <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <span class="text-[#3063E6] text-[10px] font-bold">Appts</span>
            </div>
        @else
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span class="text-white text-[10px] font-medium">Appts</span>
        @endif
    </a>

    <!-- More -->
    @if($role === 'user')
        <a href="{{ route('user.more') }}" class="flex flex-col items-center justify-center cursor-pointer {{ $active === 'more' ? '' : 'opacity-80 hover:opacity-100' }} transition w-16">
            @if($active === 'more')
                <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    <span class="text-[#3063E6] text-[10px] font-bold">More</span>
                </div>
            @else
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span class="text-white text-[10px] font-medium">More</span>
            @endif
        </a>
    @else
        <form method="POST" action="{{ route('logout') }}" class="inline m-0 p-0 w-16">
            @csrf
            <button type="submit" class="flex flex-col items-center justify-center w-full cursor-pointer opacity-80 hover:opacity-100 transition focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span class="text-white text-[10px] font-medium">More</span>
            </button>
        </form>
    @endif
</div>
