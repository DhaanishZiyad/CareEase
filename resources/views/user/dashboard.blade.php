<x-app-layout>
    @php
        $firstName = explode(' ', auth()->user()->name)[0];
    @endphp
    <!-- Orientation Header -->
    <x-blue-header :title="'Hello, ' . $firstName . '!'" subtitle="Here is your schedule for today." role="user" active="home" />

    <div class="flex flex-col items-center p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full min-h-[65vh] text-center mt-4">
        
        <h3 class="text-slate-400 font-bold uppercase tracking-widest text-sm mb-8">What's Next</h3>

        <div id="dashboard-activity" class="w-full">
            @if($nextActivity)
                
                <!-- THE FOCAL POINT -->
                @if($nextActivity['type'] === 'timeSlot')
                    <div class="flex flex-col items-center gap-10 w-full animate-fade-in-up">
                        
                        <!-- Title & Subtitle Info -->
                        <div class="flex flex-col items-center gap-3">
                            <h2 class="text-slate-900 font-extrabold text-5xl sm:text-6xl tracking-tight text-center leading-tight">
                                {{ $nextActivity['time'] }} Medicines
                            </h2>
                            <div class="flex items-center justify-center gap-2 text-slate-500 font-bold text-lg mt-2">
                                <span>{{ $nextActivity['isTomorrow'] ? 'Tomorrow' : 'Today' }} • {{ $nextActivity['time'] }}</span>
                            </div>
                            <div class="flex items-center justify-center gap-2 font-bold text-xl">
                                @if($nextActivity['carbon']->isFuture())
                                    <span class="text-[#3063E6]">In {{ $nextActivity['carbon']->diffForHumans(null, true) }}</span>
                                @else
                                    <span class="text-amber-500">Overdue</span>
                                @endif
                            </div>
                        </div>
                                                
                        <!-- Details Bubbles (Multiple Medications) -->
                        <div class="flex flex-col items-center gap-3 w-full">
                            @foreach($nextActivity['meds'] as $medItem)
                                <div class="bg-blue-50/70 border border-blue-100 px-6 py-4 rounded-3xl w-full max-w-sm flex items-center justify-between shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-3 h-3 rounded-full bg-[#3063E6]"></div>
                                        <span class="text-slate-800 font-bold text-xl">{{ $medItem['medication']->name }}</span>
                                    </div>
                                    <span class="text-slate-500 font-bold text-sm whitespace-nowrap ml-4">
                                        {{ $medItem['medication']->dosage_amount }} {{ strtolower($medItem['medication']->dosage_type) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Action Button -->
                        <div class="mt-4 w-full max-w-sm">
                            <a href="{{ route('user.medications.timeslot', ['time' => $nextActivity['time']]) }}" 
                               class="w-full py-5 rounded-2xl font-bold text-xl transition shadow-lg shadow-blue-200 flex items-center justify-center bg-[#3063E6] hover:bg-blue-700 text-white">
                                View Details
                            </a>
                        </div>
                    </div>
                @elseif($nextActivity['type'] === 'appointment')
                    <div class="flex flex-col items-center gap-10 w-full animate-fade-in-up">
                        
                        <!-- Appointment Info -->
                        <div class="flex flex-col items-center gap-3">
                            <h2 class="text-slate-900 font-extrabold text-5xl sm:text-6xl tracking-tight text-center leading-tight">
                                {{ $nextActivity['appointment']->provider->name ?? 'Doctor Appointment' }}
                            </h2>
                            <div class="flex items-center justify-center gap-2 text-slate-500 font-bold text-lg mt-2">
                                <span>
                                    @if($nextActivity['carbon']->isToday())
                                        Today • 
                                    @elseif($nextActivity['carbon']->isTomorrow())
                                        Tomorrow • 
                                    @else
                                        {{ $nextActivity['carbon']->format('M j') }} • 
                                    @endif
                                    {{ \Carbon\Carbon::parse($nextActivity['appointment']->time)->format('g:i A') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-center gap-2 font-bold text-xl">
                                @if($nextActivity['carbon']->isFuture())
                                    <span class="text-[#3063E6]">In {{ $nextActivity['carbon']->diffForHumans(null, true) }}</span>
                                @else
                                    <span class="text-amber-500">Overdue</span>
                                @endif
                            </div>
                        </div>
                                                
                        <!-- Appointment Details -->
                        <div class="bg-blue-50/70 border border-blue-100 px-6 py-4 rounded-3xl w-full max-w-sm flex flex-col items-center justify-center gap-1 shadow-sm">
                            <span class="text-blue-500 font-bold text-xs uppercase tracking-widest">Reason</span>
                            <span class="text-slate-800 font-bold text-2xl text-center">{{ $nextActivity['appointment']->reason }}</span>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="mt-4 w-full max-w-sm">
                            <a href="{{ route('user.appointments.show', $nextActivity['appointment']->id) }}" 
                               class="w-full py-5 rounded-2xl font-bold text-xl transition shadow-lg shadow-blue-200 flex items-center justify-center bg-[#3063E6] hover:bg-blue-700 text-white">
                                View Details
                            </a>
                        </div>
                    </div>
                @endif

                <!-- THE HORIZON (Secondary Context) -->
                @if(isset($subsequentEvents) && $subsequentEvents->count() > 0)
                    <div class="mt-14 w-full max-w-sm animate-fade-in-up" style="animation-delay: 0.15s; animation-fill-mode: both;">
                        <h4 class="text-slate-400 font-bold uppercase tracking-widest text-[11px] mb-3 text-center">Coming Up Later</h4>
                        <div class="flex flex-col gap-2.5">
                            @foreach($subsequentEvents as $event)
                                @if($event['type'] === 'timeSlot')
                                    <a href="{{ route('user.medications') }}" class="bg-slate-50/80 hover:bg-slate-100 transition px-5 py-3.5 rounded-2xl flex items-center justify-between shadow-sm border border-slate-100">
                                        <div class="flex items-center gap-3">
                                            <div class="w-1.5 h-1.5 rounded-full bg-slate-400"></div>
                                            <span class="text-slate-600 font-bold text-sm">
                                                {{ count($event['meds']) }} {{ count($event['meds']) === 1 ? 'Medication' : 'Medications' }}
                                            </span>
                                        </div>
                                        <span class="text-slate-400 font-bold text-xs">
                                            {{ isset($event['isTomorrow']) && $event['isTomorrow'] ? 'Tomorrow ' : '' }}{{ $event['time'] }}
                                        </span>
                                    </a>
                                @elseif($event['type'] === 'appointment')
                                    <a href="{{ route('user.appointments.show', $event['appointment']->id) }}" class="bg-slate-50/80 hover:bg-slate-100 transition px-5 py-3.5 rounded-2xl flex items-center justify-between shadow-sm border border-slate-100">
                                        <div class="flex items-center gap-3">
                                            <div class="w-1.5 h-1.5 rounded-full bg-slate-400"></div>
                                            <span class="text-slate-600 font-bold text-sm">{{ $event['appointment']->provider->name ?? 'Appointment' }}</span>
                                        </div>
                                        <span class="text-slate-400 font-bold text-xs">
                                            {{ $event['carbon']->isToday() ? '' : ($event['carbon']->isTomorrow() ? 'Tomorrow ' : $event['carbon']->format('M j ')) }}
                                            {{ \Carbon\Carbon::parse($event['appointment']->time)->format('g:i A') }}
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
                
            @else
                <div class="flex flex-col items-center justify-center text-center animate-fade-in-up mt-12">
                    <div class="w-28 h-28 bg-[#1FA84A] text-white rounded-full flex items-center justify-center mb-8 shadow-xl shadow-green-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-14 h-14">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-slate-900 text-5xl font-extrabold mb-4 tracking-tight">All caught up!</h3>
                    <p class="text-slate-500 font-medium text-xl max-w-xs">You have no upcoming events scheduled right now.</p>
                </div>
            @endif
        </div>
    </div>

    <x-bottom-nav role="user" active="home" />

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
