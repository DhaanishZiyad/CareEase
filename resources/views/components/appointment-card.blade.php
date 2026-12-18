@props(['appointment', 'role' => 'user', 'color' => 'blue'])

@php
    $bgColor = $color === 'blue' ? 'bg-[#F8FAFC]' : 'bg-slate-50';
    $borderClass = $color === 'blue' ? 'border-2 border-blue-100' : 'border-2 border-slate-200';
    $isPast = $color === 'gray';
    $isCancelled = $appointment->status === 'cancelled';
    $opacityClass = ($isPast && $isCancelled) ? 'opacity-60' : 'opacity-100';
@endphp

<div x-data="{ 
    expanded: false,
    cancelAppointment(id, providerName, date, time) {
        $dispatch('dialog', {
            title: 'Cancel Appointment?',
            message: 'Cancel this appointment with ' + providerName + ' on ' + date + ' at ' + time + '?\n\nThis can\'t be undone.',
            type: 'warning',
            confirmText: 'Yes, Cancel Appointment',
            cancelText: 'No, Keep It',
            onConfirm: () => {
                fetch('/user/appointments/' + id + '/cancel', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                }).then(res => {
                    if (res.ok) window.location.reload();
                });
            }
        });
    }
}" class="{{ $bgColor }} {{ $borderClass }} {{ $opacityClass }} rounded-2xl shadow-sm overflow-hidden mb-4">
    {{-- Collapsed Row --}}
    <div data-tap-target @click="expanded = !expanded" class="p-5 flex items-center justify-between gap-5 cursor-pointer hover:bg-slate-100/50 transition-colors">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white border border-slate-200 text-slate-600 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-0.5">
                    <h4 class="text-slate-900 font-bold text-xl">{{ $appointment->provider->name ?? 'Unknown Provider' }}</h4>
                    @if($isPast)
                        @if($isCancelled)
                            <span class="inline-flex items-center rounded-lg bg-red-100 px-2.5 py-0.5 text-sm font-bold text-red-800">Cancelled</span>
                        @else
                            <span class="inline-flex items-center rounded-lg bg-slate-200 px-2.5 py-0.5 text-sm font-bold text-slate-700">Completed</span>
                        @endif
                    @endif
                </div>
                <p class="text-slate-700 text-base font-medium">{{ $appointment->provider->specialty ?? 'General' }}</p>
                <p class="text-slate-500 text-base mt-1 whitespace-nowrap">{{ $appointment->relative_date }} • {{ $appointment->time }}</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            @if($role === 'support' && $appointment->status === 'upcoming')
                <button class="hidden sm:block h-10 px-4 bg-[#DE0A0A] hover:bg-red-700 text-white font-medium rounded-xl shadow-sm transition" @click.stop="if(confirm('Cancel appointment?')) { /* TODO */ }">Cancel</button>
            @endif
            
            {{-- Expand/Collapse Indicator --}}
            <div class="text-slate-500 bg-white p-2 rounded-full shadow-sm border border-slate-200">
                <svg x-show="!expanded" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
                <svg x-show="expanded" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Expandable Detail Panel --}}
    <div x-show="expanded" x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         style="display: none;"
         class="px-5 pb-5 pt-2 bg-white flex flex-col gap-2">
        
        @if($appointment->provider->location ?? false)
            @php
                $locationParts = explode(',', $appointment->provider->location, 2);
            @endphp
            <div class="mb-1">
                <p class="text-slate-900 text-base font-bold">{{ trim($locationParts[0]) }}</p>
                @if(isset($locationParts[1]))
                    <p class="text-slate-700 text-base">{{ trim($locationParts[1]) }}</p>
                @endif
            </div>
        @endif

        @if($appointment->notes)
            <p class="text-slate-700 text-base">{{ $appointment->notes }}</p>
        @endif
        
        @if($role === 'support' && $appointment->status === 'upcoming')
            <button class="sm:hidden w-full mt-4 h-12 bg-[#DE0A0A] hover:bg-red-700 text-white font-medium rounded-xl shadow-sm transition" @click.stop="if(confirm('Cancel appointment?')) { /* TODO */ }">Cancel</button>
        @endif

        @if(!$isPast && $appointment->status !== 'cancelled' && $role === 'user')
            <div class="mt-4 pt-4 border-t border-slate-200">
                <button type="button" 
                        @click.stop="cancelAppointment({{ $appointment->id }}, '{{ addslashes($appointment->provider->name ?? '') }}', '{{ addslashes($appointment->relative_date) }}', '{{ addslashes($appointment->time) }}')"
                        class="w-full sm:w-auto inline-flex items-center justify-center min-h-12 px-5 rounded-xl border-2 border-red-300 text-red-700 hover:bg-red-50 font-bold text-base transition-colors">
                    Cancel Appointment
                </button>
            </div>
        @endif
    </div>
</div>
