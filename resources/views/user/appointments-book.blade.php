<x-app-layout>
    <x-page-header title="Book Appointment" :backUrl="route('user.appointments')" />

    {{-- Struggle detector wrapper --}}
    <div x-data="struggleDetector({
             screen: 'appointments.book',
             adaptiveEnabled: {{ $adaptiveEnabled ? 'true' : 'false' }},
             thresholds: {
                 errorThreshold:   {{ $struggleThresholds['error_threshold'] ?? 2 }},
                 idleTimeoutMs:    {{ $struggleThresholds['idle_timeout_ms'] ?? 15000 }},
                 backNavThreshold: {{ $struggleThresholds['back_nav_threshold'] ?? 3 }},
                 deadTapThreshold: {{ $struggleThresholds['dead_tap_threshold'] ?? 3 }},
                 deadTapWindowMs:  {{ $struggleThresholds['dead_tap_window_ms'] ?? 10000 }},
                 rapidTapCount:    {{ $struggleThresholds['rapid_tap_count'] ?? 3 }},
                 rapidTapWindowMs: {{ $struggleThresholds['rapid_tap_window_ms'] ?? 1500 }},
                 rapidTapRadiusPx: {{ $struggleThresholds['rapid_tap_radius_px'] ?? 40 }}
             }
         })"
         @appointment-error.window="onError()"
         @task-completed.window="onTaskComplete()">

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full"
         x-data="{
             step: 1,
             selectedProvider: null,
             selectedProviderName: '',
             selectedProviderSpecialty: '',
             selectedDate: '',
             selectedTime: '',
             dates: [],
             datesLoading: false,
             datesLoaded: false,
             times: [],
             timesLoading: false,
             timesLoaded: false,
             loading: false,
             error: null,
             success: false,

             fetchDates() {
                 if (!this.selectedProvider) return;
                 this.datesLoading = true;
                 this.datesLoaded  = false;
                 this.dates        = [];
                 this.selectedDate = '';
                 this.selectedTime = '';
                 this.times        = [];
                 this.timesLoaded  = false;

                 const url = '{{ route('user.appointments.available-dates') }}'
                     + '?provider_id=' + encodeURIComponent(this.selectedProvider);

                 fetch(url, {
                     headers: { 'Accept': 'application/json' }
                 })
                 .then(r => r.json())
                 .then(data => {
                     this.dates        = data.dates || [];
                     this.datesLoading = false;
                     this.datesLoaded  = true;
                 })
                 .catch(() => {
                     this.dates        = [];
                     this.datesLoading = false;
                     this.datesLoaded  = true;
                 });
             },

             fetchTimes() {
                 if (!this.selectedProvider || !this.selectedDate) return;
                 this.timesLoading = true;
                 this.timesLoaded  = false;
                 this.selectedTime = '';
                 this.times        = [];

                 const url = '{{ route('user.appointments.available-times') }}'
                     + '?provider_id=' + encodeURIComponent(this.selectedProvider)
                     + '&date='        + encodeURIComponent(this.selectedDate);

                 fetch(url, {
                     headers: { 'Accept': 'application/json' }
                 })
                 .then(r => r.json())
                 .then(data => {
                     this.times        = data.times || [];
                     this.timesLoading = false;
                     this.timesLoaded  = true;
                 })
                 .catch(() => {
                     this.times        = [];
                     this.timesLoading = false;
                     this.timesLoaded  = true;
                 });
             },

             submitForm() {
                 if (this.loading || !this.selectedTime) return;
                 this.loading = true;
                 this.error   = null;

                 const form = this.$refs.bookingForm;
                 const data = new FormData(form);

                 fetch('{{ route('user.appointments.store') }}', {
                     method: 'POST',
                     headers: {
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept':       'application/json',
                     },
                     body: data
                 })
                 .then(res => res.json())
                 .then(data => {
                     this.loading = false;
                     if (data.success) {
                         this.success = true;
                         this.$dispatch('task-completed');
                     } else {
                         this.error = data.message || 'Failed to book appointment.';
                         this.$dispatch('appointment-error');
                     }
                 })
                 .catch(() => {
                     this.loading = false;
                     this.error   = 'A network error occurred. Please try again.';
                     this.$dispatch('appointment-error');
                 });
             }
         }">

        {{-- ── Step 1: Choose Provider ───────────────────────────────── --}}
        <div x-show="step === 1 && !success">

            <div>
                <label class="block text-slate-900 font-bold text-xl mb-4 px-2">Who would you like to see?</label>
                <div class="flex flex-col gap-3">
                    @forelse($providers as $provider)
                        <label class="cursor-pointer" @click="selectedProvider = {{ $provider->id }}; selectedProviderName = '{{ addslashes($provider->name) }}'; selectedProviderSpecialty = '{{ addslashes($provider->specialty) }}'; step = 2; fetchDates()">
                            <div data-next-action class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center gap-5 transition-all hover:border-blue-300"
                                 :class="selectedProvider === {{ $provider->id }} ? 'border-[#3063E6] bg-[#F0F4FC]' : ''">
                                <div class="w-14 h-14 bg-[#EAF7ED] text-[#1FA84A] rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </div>
                                <div class="flex-grow">
                                    <h4 class="text-slate-900 font-bold text-xl">{{ $provider->name }}</h4>
                                    <p class="text-slate-600 text-base font-medium">{{ $provider->specialty }}</p>
                                    @if($provider->location)
                                        <p class="text-slate-500 text-sm mt-1">📍 {{ $provider->location }}</p>
                                    @endif
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-500">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </div>
                        </label>
                    @empty
                        <div class="bg-[#F1F5F9] border border-dashed border-slate-300 rounded-3xl p-8 text-center">
                            <p class="text-slate-500 text-lg font-medium">No healthcare providers added yet.</p>
                            <a href="{{ route('user.providers') }}" class="mt-4 inline-block text-[#3063E6] font-bold text-base hover:underline">
                                Add a provider →
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ── Step 2: Choose Date & Time ───────────────────────────── --}}
        <form x-ref="bookingForm" x-show="step === 2 && !success" method="POST" @submit.prevent="submitForm()">
            @csrf
            <input type="hidden" name="provider_id" :value="selectedProvider">
            <input type="hidden" name="date"        :value="selectedDate">
            <input type="hidden" name="time"        :value="selectedTime">

            {{-- Back button (Change Provider) --}}
            <button type="button" @click="step = 1; error = null; selectedDate = ''; selectedTime = ''; times = []; timesLoaded = false; dates = []; datesLoaded = false;"
                    class="flex items-center gap-2 text-[#3063E6] font-medium text-base mb-6 hover:underline">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                Change Provider
            </button>

            {{-- Selected Provider Context --}}
            <div class="mb-8 flex items-center gap-4 bg-slate-50 border-2 border-slate-100 rounded-2xl p-4">
                <div class="w-12 h-12 bg-[#EAF7ED] text-[#1FA84A] rounded-full flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-medium mb-0.5">Booking with</p>
                    <p class="text-slate-900 font-bold text-lg leading-none">
                        <span x-text="selectedProviderName"></span> 
                        <span class="text-slate-500 font-medium mx-1">&middot;</span> 
                        <span x-text="selectedProviderSpecialty" class="text-slate-600 font-medium text-base"></span>
                    </p>
                </div>
            </div>

            <p class="text-slate-900 font-bold text-xl mb-6">When would you like to visit?</p>

            {{-- Date Picker --}}
            <div class="mb-8">
                <label class="block text-slate-700 font-medium text-base mb-2">Date</label>

                {{-- Loading Dates --}}
                <div x-show="datesLoading" style="display:none;" class="bg-slate-50 rounded-2xl p-6 text-center border-2 border-slate-100">
                    <div class="flex items-center justify-center gap-2 text-slate-500">
                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span class="font-medium text-base">Finding available dates…</span>
                    </div>
                </div>

                {{-- No Dates Available --}}
                <div x-show="datesLoaded && dates.length === 0"
                     style="display:none;"
                     class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-6 text-center">
                    <p class="text-amber-700 font-bold text-base">No upcoming availability for this provider.</p>
                    <p class="text-amber-600 font-medium text-sm mt-1">Please choose a different provider.</p>
                </div>

                {{-- Date Grid --}}
                <div x-show="datesLoaded && dates.length > 0"
                     style="display:none;"
                     class="grid grid-cols-2 gap-3">
                    <template x-for="dateObj in dates" :key="dateObj.date">
                        <button type="button"
                                :data-next-action="!selectedDate"
                                @click="selectedDate = dateObj.date; fetchTimes()"
                                :class="selectedDate === dateObj.date
                                    ? 'bg-[#3063E6] border-[#3063E6] text-white shadow-lg shadow-blue-200'
                                    : 'bg-white border-slate-200 text-slate-700 hover:border-blue-300 hover:text-[#3063E6]'"
                                class="border-2 rounded-2xl py-3.5 px-4 font-bold text-base transition-all text-center flex items-center justify-center">
                            <span x-text="dateObj.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Time Slots --}}
            <div class="mb-8">
                <label class="block text-slate-700 font-medium text-base mb-3">Time</label>

                {{-- Waiting for date --}}
                <div x-show="!selectedDate" class="bg-slate-50 rounded-2xl p-6 text-center border-2 border-dashed border-slate-200">
                    <p class="text-slate-500 font-medium text-base">Choose a date above to see available times.</p>
                </div>

                {{-- Loading --}}
                <div x-show="selectedDate && timesLoading" style="display:none;" class="bg-slate-50 rounded-2xl p-6 text-center border-2 border-slate-100">
                    <div class="flex items-center justify-center gap-2 text-slate-500">
                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span class="font-medium text-base">Checking availability…</span>
                    </div>
                </div>

                {{-- No slots --}}
                <div x-show="selectedDate && timesLoaded && times.length === 0 && !timesLoading"
                     style="display:none;"
                     class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-6 text-center">
                    <p class="text-amber-700 font-bold text-base">No available times on this date.</p>
                    <p class="text-amber-600 font-medium text-sm mt-1">Please choose another date.</p>
                </div>

                {{-- Time grid --}}
                <div x-show="selectedDate && timesLoaded && times.length > 0 && !timesLoading"
                     style="display:none;"
                     class="grid grid-cols-3 gap-3">
                    <template x-for="time in times" :key="time">
                        <button type="button"
                                :data-next-action="!selectedTime"
                                @click="selectedTime = time"
                                :class="selectedTime === time
                                    ? 'bg-[#3063E6] border-[#3063E6] text-white shadow-lg shadow-blue-200'
                                    : 'bg-white border-slate-200 text-slate-700 hover:border-blue-300 hover:text-[#3063E6]'"
                                class="border-2 rounded-2xl py-3.5 font-bold text-base transition-all text-center"
                                x-text="time">
                        </button>
                    </template>
                </div>
            </div>

            {{-- Optional Notes --}}
            <div class="mb-8">
                <label class="block text-slate-700 font-medium text-base mb-2" for="appt-notes">
                    Notes <span class="text-slate-500 font-normal">(optional)</span>
                </label>
                <textarea id="appt-notes" name="notes" rows="3"
                          placeholder="Any special requests or information for the doctor…"
                          class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white resize-none"></textarea>
            </div>

            {{-- Error Message --}}
            <p x-show="error" x-text="error" class="text-red-600 text-base font-medium mb-4 text-center" style="display: none;"></p>

            {{-- Submit --}}
            <button type="submit"
                    :data-next-action="!!(selectedTime && !loading)"
                    :disabled="loading || !selectedTime"
                    class="w-full h-16 rounded-2xl font-bold text-xl shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] flex items-center justify-center gap-3 transition"
                    :class="(loading || !selectedTime)
                        ? 'bg-slate-200 text-slate-500 cursor-not-allowed shadow-none'
                        : 'bg-[#3063E6] hover:bg-blue-700 text-white'">
                <span x-show="!loading">Confirm Booking</span>
                <span x-show="loading" style="display: none;" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Booking…
                </span>
            </button>
        </form>

        {{-- ── Success State ─────────────────────────────────────────── --}}
        <div x-show="success" style="display: none;" class="text-center py-12">
            <div class="w-24 h-24 bg-green-100 text-[#1FA84A] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <h3 class="text-slate-900 text-2xl font-bold mb-2">Appointment Booked!</h3>
            <p class="text-slate-500 text-lg mb-8">Your appointment has been confirmed successfully.</p>
            <a href="{{ route('user.appointments') }}"
               class="inline-block bg-[#3063E6] text-white px-10 py-4 rounded-2xl font-bold text-lg hover:bg-blue-700 transition">
                View Appointments
            </a>
        </div>
    </div>

    </div> {{-- end struggleDetector wrapper --}}

    <x-bottom-nav role="user" active="appts" />
</x-app-layout>
