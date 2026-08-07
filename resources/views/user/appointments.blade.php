<x-app-layout>
    <x-blue-header title="Appointments" subtitle="Your upcoming visits" role="user" active="appts" />

    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">

        @if($today->count() > 0)
            <div class="mb-6">
                <h2 class="text-slate-900 text-2xl font-extrabold">Today</h2>
            </div>
            <div class="flex flex-col gap-4 mb-12">
                @foreach($today as $appointment)
                    <x-appointment-card :appointment="$appointment" role="user" color="blue" />
                @endforeach
            </div>
        @endif

        @if($tomorrow->count() > 0)
            <div class="mb-6">
                <h2 class="text-slate-900 text-2xl font-extrabold">Tomorrow</h2>
            </div>
            <div class="flex flex-col gap-4 mb-12">
                @foreach($tomorrow as $appointment)
                    <x-appointment-card :appointment="$appointment" role="user" color="blue" />
                @endforeach
            </div>
        @endif

        @if($upcoming->count() > 0)
            <div class="mb-6">
                <h2 class="text-slate-900 text-2xl font-extrabold">Upcoming</h2>
            </div>
            <div class="flex flex-col gap-4 mb-12">
                @foreach($upcoming as $appointment)
                    <x-appointment-card :appointment="$appointment" role="user" color="blue" />
                @endforeach
            </div>
        @endif

        @if($today->isEmpty() && $tomorrow->isEmpty() && $upcoming->isEmpty())
            <div class="flex flex-col items-center justify-center text-center py-12 mb-12">
                <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mb-6 shadow-sm border border-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
                <h3 class="text-slate-900 text-2xl font-extrabold mb-2 tracking-tight">No upcoming appointments</h3>
                <p class="text-slate-500 font-medium text-lg">Your future appointments will appear here.</p>
            </div>
        @endif

        <div class="mb-6">
            <h2 class="text-slate-900 text-2xl font-extrabold">Past Visits</h2>
        </div>

        <div class="flex flex-col gap-4 mb-8">
            @forelse($past as $appointment)
                <x-appointment-card :appointment="$appointment" role="user" color="gray" />
            @empty
                <p class="text-slate-500 text-center py-6 text-lg font-medium">No past visits.</p>
            @endforelse
        </div>


    </div>

    <x-bottom-nav role="user" active="appts" />
</x-app-layout>
