<x-app-layout>
    <x-blue-header title="Medications" subtitle="Your daily schedule" role="user" active="meds" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">
        
        <div class="mb-6 flex items-baseline gap-2">
            <h2 class="text-slate-900 text-xl font-bold">Today</h2>
            <p class="text-slate-500 text-lg">&bull; {{ now()->format('l, F j') }}</p>
        </div>

        <div class="flex flex-col w-full gap-6">
            @forelse($groupedMeds as $time => $medsAtTime)
                <div>
                    <h3 class="text-slate-800 text-lg font-bold mb-3 pl-2 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-[#3063E6]">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ $time }}
                    </h3>
                    <div class="flex flex-col gap-2">
                        @foreach($medsAtTime as $med)
                            <x-medication-item :medication="$med['medication']" :time="$med['time']" role="user" :takenToday="$takenToday" />
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-green-50 border border-green-200 rounded-3xl p-8 text-center shadow-sm mt-4">
                    <div class="w-20 h-20 bg-[#1FA84A] text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-10 h-10">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-green-800 text-2xl font-bold">You're all set!</h3>
                    <p class="text-green-700 mt-2 text-lg">No medications scheduled for today.</p>
                </div>
            @endforelse
        </div>
        
    </div>

    <x-bottom-nav role="user" active="meds" />
</x-app-layout>
