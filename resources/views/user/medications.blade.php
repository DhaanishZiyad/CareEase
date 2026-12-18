<x-app-layout>
    <x-blue-header title="Medications" subtitle="Your daily schedule" role="user" active="meds" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8 flex flex-col gap-8">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
            <div class="flex items-baseline gap-2">
                <h2 class="text-slate-900 text-3xl font-extrabold tracking-tight">Today</h2>
                <p class="text-slate-500 font-bold text-lg">&bull; {{ now()->format('M j') }}</p>
            </div>
            <a href="{{ route('user.medications.manage') }}"
               class="inline-flex w-full sm:w-auto items-center justify-center gap-2 h-12 sm:h-10 px-4 border-2 border-[#3063E6] text-[#3063E6] hover:bg-blue-50 font-bold text-base rounded-xl transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add / Manage
            </a>
        </div>

        <div class="flex flex-col w-full gap-6">
            @forelse($groupedMeds as $time => $medsAtTime)
                @php
                    $allTaken = true;
                    foreach ($medsAtTime as $med) {
                        if (!array_key_exists($med['medication']->id . ':' . $time, $takenToday)) {
                            $allTaken = false;
                            break;
                        }
                    }
                @endphp
                <div class="bg-white border-2 {{ $allTaken ? 'border-green-100' : 'border-blue-100' }} rounded-3xl p-6 shadow-sm flex flex-col gap-4 relative overflow-hidden transition hover:shadow-md">
                    <!-- Background Decoration -->
                    <div class="absolute -right-6 -top-6 w-32 h-32 {{ $allTaken ? 'bg-green-50/50' : 'bg-blue-50/50' }} rounded-full blur-2xl pointer-events-none"></div>

                    <div class="flex justify-between items-center relative z-10">
                        <h3 class="text-slate-900 text-2xl font-extrabold tracking-tight">{{ $time }}</h3>
                        @if($allTaken)
                            <span class="bg-green-100 text-green-700 font-bold text-sm uppercase tracking-widest px-3 py-1 rounded-full flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                Completed
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2 relative z-10">
                        @php
                            $displayMeds = collect($medsAtTime)->take(4);
                            $remainingCount = count($medsAtTime) - 4;
                        @endphp
                        @foreach($displayMeds as $med)
                            @php
                                $isTaken = array_key_exists($med['medication']->id . ':' . $time, $takenToday);
                            @endphp
                            <div class="flex items-center gap-3">
                                <div class="w-2.5 h-2.5 rounded-full {{ $isTaken ? 'bg-green-500' : 'bg-slate-300' }}"></div>
                                <span class="text-slate-700 font-bold text-lg {{ $isTaken ? 'line-through opacity-60' : '' }}">
                                    {{ $med['medication']->name }} <span class="text-slate-500 font-medium text-base ml-1">{{ $med['medication']->dosage_amount }} {{ strtolower($med['medication']->dosage_type) }}</span>
                                </span>
                            </div>
                        @endforeach

                        @if($remainingCount > 0)
                            <div class="flex items-center gap-3 mt-1">
                                <div class="w-2.5 h-2.5 rounded-full bg-transparent"></div>
                                <span class="text-slate-500 font-bold text-sm bg-slate-50 px-3 py-1 rounded-full border border-slate-100 shadow-sm">+ {{ $remainingCount }} more</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-2 relative z-10">
                        <a href="{{ route('user.medications.timeslot', ['time' => $time]) }}" 
                           class="w-full py-4 rounded-xl font-bold text-lg transition flex items-center justify-center {{ $allTaken ? 'bg-slate-50 text-slate-600 hover:bg-slate-100' : 'bg-[#3063E6] hover:bg-blue-700 text-white shadow-md shadow-blue-200' }}">
                            {{ $allTaken ? 'View Details' : 'Take Medications' }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center text-center py-10 animate-fade-in-up">
                    <div class="w-24 h-24 bg-[#1FA84A] text-white rounded-full flex items-center justify-center mb-6 shadow-md shadow-green-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-slate-900 text-4xl font-extrabold mb-3">You're all set!</h3>
                    <p class="text-slate-500 font-medium text-xl">No medications scheduled for today.</p>
                </div>
            @endforelse
        </div>
        
    </div>

    <x-bottom-nav role="user" active="meds" />

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.4s ease-out forwards;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</x-app-layout>
