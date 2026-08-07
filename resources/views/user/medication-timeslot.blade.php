<x-app-layout>
    @php
        $totalMeds = count($medsAtTime);
        $completedMeds = collect($medsAtTime)->filter(function($med) use ($takenToday) {
            return array_key_exists($med['medication']->id . ':' . $med['time'], $takenToday);
        })->count();
    @endphp

    <div x-data="struggleDetector({
             screen: 'medications.timeslot',
             adaptiveEnabled: {{ $adaptiveEnabled ? 'true' : 'false' }},
             thresholds: {
                 errorThreshold:   {{ $struggleThresholds['error_threshold'] ?? 2 }},
                 idleTimeoutMs:    {{ $struggleThresholds['idle_timeout_ms'] ?? 15000 }},
                 backNavThreshold: {{ $struggleThresholds['back_nav_threshold'] ?? 3 }}
             }
         })"
         @medication-error.window="onError()"
         class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">
        
        <div class="mb-8 flex flex-col gap-4">
            <a href="{{ route('user.dashboard') }}" class="text-slate-400 font-bold text-sm flex items-center gap-1.5 w-max hover:text-slate-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
            <div>
                <h2 class="text-slate-900 text-3xl font-extrabold tracking-tight">{{ $time }} Medications</h2>
                <p class="text-slate-500 font-medium text-lg mt-1">The following medications are due now.</p>
            </div>
        </div>

        <div x-data="{ 
                total: {{ $totalMeds }}, 
                completed: {{ $completedMeds }},
                sessionComplete: {{ $completedMeds >= $totalMeds && $totalMeds > 0 ? 'true' : 'false' }},
                
                checkCompletion() {
                    if(this.completed >= this.total) {
                        setTimeout(() => { this.sessionComplete = true; }, 2000);
                    }
                }
             }" 
             x-init="if(!sessionComplete) checkCompletion()"
             @medication-resolved.window="
                completed++;
                checkCompletion();
             "
             class="flex flex-col w-full relative">
             
            <!-- Progress indicator -->
            <div x-show="!sessionComplete && total > 0" class="flex items-center justify-start mb-4">
                <span class="text-slate-500 font-bold text-sm tracking-wide" x-text="completed + ' of ' + total + ' completed'"></span>
            </div>
             
            <!-- Medication List -->
            <div x-show="!sessionComplete" x-transition.opacity.duration.300ms class="flex flex-col w-full gap-2">
                @foreach($medsAtTime as $med)
                    <x-medication-item :medication="$med['medication']" :time="$med['time']" role="user" :takenToday="$takenToday" :hideTime="true" />
                @endforeach
            </div>

            <!-- Session Complete State -->
            <div x-show="sessionComplete" style="display: none;" x-transition.opacity.duration.500ms class="flex flex-col items-center justify-center text-center py-12 sm:py-20 animate-fade-in-up">
                <div class="w-24 h-24 bg-[#1FA84A] text-white rounded-full flex items-center justify-center mb-8 shadow-xl shadow-green-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <h3 class="text-slate-900 text-3xl sm:text-4xl font-extrabold mb-10 tracking-tight">{{ $time }} medications complete</h3>
                <a href="{{ route('user.dashboard') }}" class="px-10 py-4 rounded-2xl font-bold text-xl transition shadow-xl shadow-blue-300/50 flex items-center justify-center bg-[#3063E6] hover:bg-blue-700 text-white w-full sm:w-auto">
                    Return to Dashboard
                </a>
            </div>
            
        </div>
        
    </div>

    <x-bottom-nav role="user" active="home" />
</x-app-layout>
