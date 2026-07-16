~<x-app-layout>
    <x-blue-header title="{{ $time }}" subtitle="{{ now()->format('l, F j, Y') }}" role="user" active="home" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">
        
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-slate-900 text-xl font-bold">Scheduled Medications</h2>
            <a href="{{ route('user.dashboard') }}" class="text-[#3063E6] font-medium text-sm flex items-center gap-1 hover:underline">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
                Back to Dashboard
            </a>
        </div>

        <div class="flex flex-col w-full gap-2">
            @foreach($medsAtTime as $med)
                <x-medication-item :medication="$med['medication']" :time="$med['time']" role="user" :takenToday="$takenToday" />
            @endforeach
        </div>
        
    </div>

    <x-bottom-nav role="user" active="home" />
</x-app-layout>
