@props(['medication', 'time' => null, 'role' => 'user', 'takenToday' => [], 'hideTime' => false])

@php
    $displayTime = $time ?? ($medication->times[0] ?? 'N/A');
    $logStatus = $takenToday[$medication->id . ':' . $displayTime] ?? '';
    if ($logStatus === '' && in_array($medication->id . ':' . $displayTime, $takenToday)) {
        // Fallback for simple arrays
        $logStatus = 'taken';
    }
    
    $carbonTime = \Carbon\Carbon::parse(today()->format('Y-m-d') . ' ' . $displayTime);
    $diffMins = $carbonTime->diffInMinutes(now(), false);
    
    $earlyWindow = config('careease.medication.early_window', 30);
    $gracePeriod = config('careease.medication.grace_period', 30);
    
    $isTooEarly = $diffMins < -$earlyWindow;
    $isOverdue = $diffMins > $gracePeriod;
    $earlyTimeForHumans = $carbonTime->diffForHumans(null, true);
@endphp

@if($role === 'support')
    <!-- Support Person: Expandable with Edit/Remove -->
    <div x-data="{ expanded: false }" 
         class="transition-all duration-300 overflow-hidden"
         :class="expanded ? 'bg-[#F0F4FC] shadow-sm my-4 rounded-2xl border-2 border-blue-100' : 'border-b border-slate-300 rounded-none'">
        
        <div data-tap-target @click="expanded = !expanded" 
             class="flex items-center justify-between cursor-pointer transition p-4 md:p-5"
             :class="expanded ? '' : 'hover:bg-slate-50'">
            <div class="flex items-center gap-4">
                <div class="flex items-center justify-center w-12 h-12 rounded-full flex-shrink-0 transition-colors"
                     :class="expanded ? 'bg-[#3063E6] text-white shadow-sm' : 'bg-transparent text-[#3063E6] -ml-2'">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7">
                      <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                      <path d="m8.5 8.5 7 7"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-bold text-lg">{{ $medication->name }}</h4>
                    <p class="text-slate-700 text-base mt-0.5">{{ $medication->dosage_amount }} {{ strtolower($medication->dosage_type) }}</p>
                </div>
            </div>
            <div class="text-slate-900 transition-transform duration-300" :class="{'rotate-180': expanded}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </div>
        </div>

        <div x-show="expanded" x-transition.opacity.duration.200ms style="display: none;" class="pb-5 px-4 md:px-5 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="flex flex-col gap-3">
                <div class="inline-block border border-[#3063E6] text-[#3063E6] rounded-full px-4 py-1 text-sm font-bold self-start bg-white shadow-sm">{{ ucfirst($medication->status) }}</div>
                <p class="text-slate-900 text-base">Next dose: <span class="font-bold">Today • {{ $displayTime }}</span></p>
            </div>
            
            <div class="flex gap-3 w-full md:w-auto">
                <a href="{{ route('support.medications.edit', $medication) }}" class="flex-1 md:flex-none md:px-10 bg-[#3063E6] text-white py-3.5 rounded-xl font-normal shadow hover:bg-blue-700 transition text-center">Edit</a>
                <button @click.stop="alert('Remove clicked')" class="flex-1 md:flex-none md:px-8 bg-[#DE0A0A] text-white py-3.5 rounded-xl font-normal shadow hover:bg-red-700 transition">Remove</button>
            </div>
        </div>
    </div>
@else
    <!-- User Role: Mark as Taken UI -->
    <div x-data="{ status: '{{ $logStatus }}', loading: false, error: false }" class="bg-white border-2 border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm mb-4 transition-all duration-300" :class="status !== '' ? 'opacity-50 bg-slate-50 border-transparent shadow-none scale-[0.97]' : ''">
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-center w-14 h-14 rounded-xl flex-shrink-0 transition-colors"
                 :class="status === 'taken' ? 'bg-green-100 text-[#1FA84A]' : (status === 'skipped' ? 'bg-slate-200 text-slate-500' : 'bg-slate-100 text-slate-500')">
                <svg x-show="status === ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                  <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                  <path d="m8.5 8.5 7 7"/>
                </svg>
                <svg x-show="status === 'taken'" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-8 h-8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <svg x-show="status === 'skipped'" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-8 h-8 text-slate-500">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </div>
            <div>
                <h4 class="text-slate-900 font-bold text-xl leading-tight transition-all" :class="status !== '' ? 'text-slate-500 line-through' : ''">{{ $medication->name }}</h4>
                <p class="text-slate-500 font-medium text-base mt-1">
                    Take {{ $medication->dosage_amount }} {{ strtolower($medication->dosage_type) }} 
                    @if(!$hideTime)
                        <span class="mx-1.5">•</span> 
                        {{ $displayTime }}
                    @endif
                </p>
                <p x-show="error" x-text="error" class="text-red-700 text-base font-medium mt-1" style="display: none;"></p>
            </div>
        </div>
        
        
        <div class="flex flex-col gap-2 w-full sm:w-auto sm:min-w-[160px] shrink-0">
            
            <form method="POST" action="{{ route('user.medications.take', $medication) }}" 
                  @submit.prevent="
                      if(loading || status !== '') return;
                      
                      let executeFetch = () => {
                          loading = true; 
                          error = false;
                          fetch($el.action, {
                              method: 'POST',
                              headers: {
                                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                  'Accept': 'application/json',
                                  'Content-Type': 'application/json'
                              },
                              body: JSON.stringify({ scheduled_time: '{{ $displayTime }}' })
                          })
                          .then(res => res.json())
                          .then(data => {
                              loading = false;
                              if(data.success) {
                                  status = 'taken';
                                  $dispatch('medication-resolved');
                              } else {
                                  error = data.message || 'Failed to update';
                              }
                          })
                          .catch(err => {
                              loading = false;
                              error = 'Network error occurred';
                          });
                      };

                      @if($isTooEarly)
                          $dispatch('dialog', {
                              title: 'Take Medication Early?',
                              message: 'This medication is scheduled for <strong>{{ \Carbon\Carbon::parse($displayTime)->format('g:i A') }}</strong>.\n\nYou are marking it as taken <strong>{{ $earlyTimeForHumans }} early</strong>.\n\nOnly continue if you have already taken this medication.',
                              type: 'info',
                              confirmText: 'Yes, Mark as Taken',
                              cancelText: 'Cancel',
                              onConfirm: executeFetch
                          });
                      @else
                          executeFetch();
                      @endif
                  " 
                  class="w-full relative">
                <button type="submit" 
                        class="w-full px-6 py-3.5 rounded-xl font-bold text-lg transition-all shadow-sm flex items-center justify-center relative overflow-hidden"
                        :class="status !== '' || loading ? 'bg-slate-100 text-slate-500 cursor-not-allowed shadow-none border border-slate-200' : 'bg-[#3063E6] hover:bg-blue-700 text-white'"
                        :data-next-action="status === '' && !loading"
                        :disabled="status !== '' || loading">
                    
                    <!-- Normal State -->
                    <span x-show="status === '' && !loading">Mark as Taken</span>
                    
                    <!-- Loading State -->
                    <span x-show="loading" style="display: none;" class="flex items-center gap-2 font-medium">
                        <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-slate-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Saving...
                    </span>

                    <!-- Taken State -->
                    <span x-show="status === 'taken'" style="display: none;" class="flex items-center gap-2 font-medium text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5 text-[#1FA84A]">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Taken
                    </span>

                    <!-- Skipped State -->
                    <span x-show="status === 'skipped'" style="display: none;" class="flex items-center gap-2 font-medium text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5 text-slate-500">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                        Skipped
                    </span>
                </button>
            </form>

            @if($isOverdue && $logStatus === '')
                <form x-show="status === ''" method="POST" action="{{ route('user.medications.skip', $medication) }}" 
                      @submit.prevent="
                          if(loading || status !== '') return;
                          
                          let executeSkip = () => {
                              loading = true; 
                              fetch($el.action, {
                                  method: 'POST',
                                  headers: {
                                      'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                      'Accept': 'application/json',
                                      'Content-Type': 'application/json'
                                  },
                                  body: JSON.stringify({ scheduled_time: '{{ $displayTime }}' })
                              })
                              .then(res => res.json())
                              .then(data => {
                                  loading = false;
                                  if(data.success) {
                                      status = 'skipped';
                                      $dispatch('medication-resolved');
                                  }
                              })
                              .catch(err => {
                                  loading = false;
                                  error = 'Network error occurred';
                              });
                          };

                          $dispatch('dialog', {
                              title: 'Skip this dose?',
                              message: 'Are you sure you want to skip taking <strong>{{ $medication->name }}</strong> for <strong>{{ \Carbon\Carbon::parse($displayTime)->format('g:i A') }}</strong>?\n\nThis will mark it as skipped for today.',
                              type: 'warning',
                              confirmText: 'Yes, Skip Dose',
                              cancelText: 'Cancel',
                              onConfirm: executeSkip
                          });
                      " 
                      class="w-full mt-2">
                    <button type="submit" 
                            class="w-full px-6 py-3.5 rounded-xl font-bold text-lg transition-all shadow-sm border-2 border-slate-300 bg-white text-slate-600 hover:bg-slate-50 hover:border-slate-400"
                            :class="status !== '' || loading ? 'border-slate-200 text-slate-500 cursor-not-allowed shadow-none' : ''"
                            :disabled="status !== '' || loading">
                        Skip Dose
                    </button>
                </form>
            @endif
        </div>
    </div>
@endif
