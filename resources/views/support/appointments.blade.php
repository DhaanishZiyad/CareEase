<x-app-layout>
    <!-- Blue Header -->
    <x-blue-header title="Your Appointments" subtitle="See your upcoming visits" role="support" active="appts" :managedUser="$managedUser" />

    <!-- Main Content -->
    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        
        <!-- Upcoming Appointments Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-slate-900 text-2xl font-bold">Upcoming Appointments</h2>
            <button class="hidden sm:flex h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-base px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Book Appointment
            </button>
        </div>

        <div class="flex flex-col gap-4 mb-10">
            @forelse($upcoming as $appointment)
                <x-appointment-card :appointment="$appointment" role="support" color="blue" />
            @empty
                <p class="text-slate-500 text-center py-8">No upcoming appointments.</p>
            @endforelse
        </div>

        <!-- Past Appointments -->
        <div class="mb-6">
            <h2 class="text-slate-900 text-2xl font-bold">Past Appointments</h2>
        </div>

        <div class="flex flex-col gap-4">
            @forelse($past as $appointment)
                <x-appointment-card :appointment="$appointment" role="support" color="gray" />
            @empty
                <p class="text-slate-500 text-center py-8">No past appointments.</p>
            @endforelse
        </div>

        <!-- Floating Book Appointment (Mobile) -->
        <button class="sm:hidden fixed bottom-[110px] right-6 z-40 h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-lg px-6 rounded-xl flex items-center justify-center gap-2 shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Book Appointment
        </button>
    </div>

    <x-bottom-nav role="support" active="appts" />
</x-app-layout>
