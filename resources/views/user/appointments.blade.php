<x-app-layout>
    <x-blue-header title="Appointments" subtitle="Your upcoming visits" role="user" active="appts" />

    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">
        
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-slate-900 text-2xl font-extrabold">Upcoming</h2>
            <a href="{{ route('user.appointments.book') }}" class="hidden sm:flex h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-base px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Book
            </a>
        </div>

        <div class="flex flex-col gap-4 mb-12">
            @forelse($upcoming as $appointment)
                <x-appointment-card :appointment="$appointment" role="user" color="blue" />
            @empty
                <div class="bg-[#F0F4FC] border border-blue-100 rounded-3xl p-8 text-center shadow-sm">
                    <div class="w-16 h-16 bg-[#3063E6] text-white rounded-full flex items-center justify-center mx-auto mb-4 opacity-50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <p class="text-slate-500 font-medium text-lg">No upcoming appointments.</p>
                </div>
            @endforelse
        </div>

        @if($recent->count() > 0)
            <div class="mb-6 mt-8">
                <h2 class="text-slate-900 text-2xl font-extrabold">Recent (Today)</h2>
            </div>

            <div class="flex flex-col gap-4 mb-12">
                @foreach($recent as $appointment)
                    <x-appointment-card :appointment="$appointment" role="user" color="gray" />
                @endforeach
            </div>
        @endif

        <div class="mb-6 mt-8">
            <h2 class="text-slate-900 text-2xl font-extrabold">Past Visits</h2>
        </div>

        <div class="flex flex-col gap-4">
            @forelse($past as $appointment)
                <x-appointment-card :appointment="$appointment" role="user" color="gray" />
            @empty
                <p class="text-slate-500 text-center py-6 text-lg font-medium">No past visits.</p>
            @endforelse
        </div>

        <!-- Floating Book Button (Mobile) -->
        <a href="{{ route('user.appointments.book') }}" class="sm:hidden fixed bottom-[110px] right-6 z-40 h-16 w-16 bg-[#3063E6] hover:bg-blue-700 text-white rounded-full flex items-center justify-center shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-8 h-8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        </a>
    </div>

    <x-bottom-nav role="user" active="appts" />
</x-app-layout>
