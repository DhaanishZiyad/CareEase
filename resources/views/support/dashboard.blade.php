<x-app-layout>
    <!-- Blue Header -->
    <x-blue-header title="Dashboard" subtitle="How can we help you today?" role="support" active="home" :managedUser="$managedUser" />

    <!-- Main Content (reuse existing dashboard layout) -->
    <div class="p-6 pb-28 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        
        <!-- Greeting -->
        <div class="mb-6 md:mb-8">
            <h2 class="text-slate-900 text-2xl font-bold">Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ auth()->user()->name }}</h2>
            <p class="text-slate-500 text-base mt-1">You are managing <span class="font-semibold text-[#3063E6]">{{ $managedUser->name }}</span></p>
        </div>

        <!-- Quick Actions Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('support.medications') }}" class="bg-[#F0F4FC] border border-blue-100 rounded-2xl p-5 flex flex-col items-center gap-3 hover:shadow-md transition cursor-pointer">
                <div class="w-12 h-12 bg-[#3063E6] text-white rounded-full flex items-center justify-center">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                      <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                      <path d="m8.5 8.5 7 7"/>
                    </svg>
                </div>
                <span class="text-slate-900 font-semibold text-sm text-center">Medications</span>
            </a>
            <a href="{{ route('support.appointments') }}" class="bg-[#F0F4FC] border border-blue-100 rounded-2xl p-5 flex flex-col items-center gap-3 hover:shadow-md transition cursor-pointer">
                <div class="w-12 h-12 bg-[#3063E6] text-white rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
                <span class="text-slate-900 font-semibold text-sm text-center">Appointments</span>
            </a>
            <a href="{{ route('support.providers') }}" class="bg-[#EAF7ED] border border-green-100 rounded-2xl p-5 flex flex-col items-center gap-3 hover:shadow-md transition cursor-pointer">
                <div class="w-12 h-12 bg-[#1FA84A] text-white rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <span class="text-slate-900 font-semibold text-sm text-center">Providers</span>
            </a>
            <a href="{{ route('support.select-user') }}" class="bg-[#FEF3C7] border border-amber-100 rounded-2xl p-5 flex flex-col items-center gap-3 hover:shadow-md transition cursor-pointer">
                <div class="w-12 h-12 bg-[#D97706] text-white rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                </div>
                <span class="text-slate-900 font-semibold text-sm text-center">Switch User</span>
            </a>
        </div>
    </div>

    <x-bottom-nav role="support" active="home" />
</x-app-layout>
