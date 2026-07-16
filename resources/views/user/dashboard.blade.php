<x-app-layout>
    @php
        $firstName = explode(' ', auth()->user()->name)[0];
    @endphp
    <!-- Orientation Header -->
    <x-blue-header :title="'Hello, ' . $firstName . '!'" subtitle="Here is your schedule for today." role="user" active="home" />

    <div class="flex flex-col items-center p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full min-h-[65vh] text-center mt-4">
        
        <div id="dashboard-activity" class="w-full">
            @if($nextActivity)
                <h3 class="text-slate-400 font-bold uppercase tracking-widest text-sm mb-8 text-center">What's Next</h3>
                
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
                                @php
                                    $carbon = $nextActivity['carbon'];
                                    $diffMins = $carbon->diffInMinutes(now(), false);
                                    $earlyWindow = config('careease.medication.early_window', 30);
                                    $gracePeriod = config('careease.medication.grace_period', 30);
                                @endphp
                                @if($diffMins < -$earlyWindow)
                                    <span class="text-slate-500">In {{ $carbon->diffForHumans(null, true) }}</span>
                                @elseif($diffMins < 0)
                                    <span class="text-[#3063E6]">In {{ $carbon->diffForHumans(null, true) }}</span>
                                @elseif($diffMins <= $gracePeriod)
                                    <span class="text-[#3063E6]">Due Now</span>
                                @else
                                    <span class="text-amber-500">Overdue by {{ $carbon->diffForHumans(now(), true) }}</span>
                                @endif
                            </div>
                        </div>
                                                
                        <!-- Details Bubbles (Multiple Medications) -->
                        <div class="flex flex-col items-center gap-3 w-full">
                            @php
                                $displayMeds = collect($nextActivity['meds'])->take(4);
                                $remainingCount = count($nextActivity['meds']) - 4;
                            @endphp
                            @foreach($displayMeds as $medItem)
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

                            @if($remainingCount > 0)
                                <div class="w-full max-w-sm flex justify-center py-2">
                                    <span class="text-slate-400 font-bold text-sm bg-slate-50 px-4 py-1.5 rounded-full border border-slate-100 shadow-sm">+ {{ $remainingCount }} more</span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Action Button -->
                        <div class="mt-4 w-full max-w-sm sticky bottom-24 z-20 pb-4">
                            <a href="{{ route('user.medications.timeslot', ['time' => $nextActivity['time']]) }}" 
                               class="w-full py-5 rounded-2xl font-bold text-xl transition shadow-xl shadow-blue-300/50 flex items-center justify-center bg-[#3063E6] hover:bg-blue-700 text-white">
                                View Details
                            </a>
                        </div>
                    </div>
                @elseif($nextActivity['type'] === 'appointment')
                    <div class="flex flex-col items-center gap-10 w-full animate-fade-in-up">
                        
                        <!-- Appointment Header Info -->
                        <div class="flex flex-col items-center gap-3">
                            <h2 class="text-slate-900 font-extrabold text-5xl sm:text-6xl tracking-tight text-center leading-tight">
                                {{ $nextActivity['appointment']->provider->name ?? 'Doctor Appointment' }}
                            </h2>
                            <!-- Specialty Subheading -->
                            <p class="text-slate-500 font-bold text-2xl tracking-wide">
                                {{ $nextActivity['appointment']->provider->specialty ?? 'General Check-up' }}
                            </p>
                            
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
                            
                            <!-- Relative Time / Status -->
                            <div class="flex items-center justify-center gap-2 font-bold text-xl mt-1">
                                @if($nextActivity['carbon']->isFuture())
                                    <span class="text-[#3063E6] bg-blue-50 px-4 py-1.5 rounded-full border border-blue-100 shadow-sm">
                                        In {{ $nextActivity['carbon']->diffForHumans(null, true) }}
                                    </span>
                                @else
                                    <span class="text-rose-600 bg-rose-50 px-4 py-1.5 rounded-full border border-rose-100 shadow-sm">
                                        Missed Appointment
                                    </span>
                                @endif
                            </div>
                        </div>
                                                
                        <!-- Context Bubble (Location & Reason) -->
                        <div class="bg-blue-50/70 border border-blue-100 p-6 rounded-3xl w-full max-w-sm flex flex-col gap-4 shadow-sm text-left">
                            
                            <!-- Location -->
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-blue-500 shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Where</span>
                                    <span class="text-slate-800 font-bold text-lg leading-tight">{{ $nextActivity['appointment']->provider->location ?? 'Clinic' }}</span>
                                </div>
                            </div>

                            <!-- Reason / Notes -->
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-blue-500 shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Why</span>
                                    <span class="text-slate-700 font-medium text-base leading-tight">{{ $nextActivity['appointment']->notes ?? 'Scheduled Visit' }}</span>
                                </div>
                            </div>

                        </div>
                        
                        <!-- Action Button -->
                        <div class="mt-4 w-full max-w-sm sticky bottom-24 z-20 pb-4">
                            <a href="{{ route('user.appointments.show', $nextActivity['appointment']->id) }}" 
                               class="w-full py-5 rounded-2xl font-bold text-xl transition shadow-xl shadow-blue-300/50 flex items-center justify-center bg-[#3063E6] hover:bg-blue-700 text-white">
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
                    <div class="w-24 h-24 bg-[#1FA84A] text-white rounded-full flex items-center justify-center mb-8 shadow-xl shadow-green-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-slate-900 text-5xl font-extrabold mb-4 tracking-tight">You're all set!</h3>
                    <p class="text-slate-500 font-medium text-xl max-w-sm">No medications or appointments are due right now.</p>
                    <p class="text-slate-400 font-medium text-lg mt-3 max-w-sm">We'll let you know when it's time for your next reminder.</p>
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
