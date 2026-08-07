<x-app-layout>
    <x-page-header title="Book Appointment" :backUrl="route('user.appointments')" />

    {{-- Struggle detector wrapper — tracks idle, back-nav, and form errors on this screen --}}
    <div x-data="struggleDetector({
             screen: 'appointments.book',
             adaptiveEnabled: {{ $adaptiveEnabled ? 'true' : 'false' }},
             thresholds: {
                 errorThreshold:   {{ $struggleThresholds['error_threshold'] ?? 2 }},
                 idleTimeoutMs:    {{ $struggleThresholds['idle_timeout_ms'] ?? 15000 }},
                 backNavThreshold: {{ $struggleThresholds['back_nav_threshold'] ?? 3 }}
             }
         })"
         @appointment-error.window="onError()">

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full"
         x-data="{ 
             step: 1, 
             selectedProvider: null,
             loading: false,
             error: null,
             success: false,
             submitForm() {
                 if (this.loading) return;
                 this.loading = true;
                 this.error = null;
                 const form = this.$refs.bookingForm;
                 const data = new FormData(form);
                 
                 fetch('{{ route('user.appointments.store') }}', {
                     method: 'POST',
                     headers: {
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json',
                     },
                     body: data
                 })
                 .then(res => res.json())
                 .then(data => {
                     this.loading = false;
                     if (data.success) {
                         this.success = true;
                     } else {
                         this.error = data.message || 'Failed to book appointment.';
                         this.$dispatch('appointment-error');
                     }
                 })
                 .catch(() => {
                     this.loading = false;
                     this.error = 'A network error occurred. Please try again.';
                     this.$dispatch('appointment-error');
                 });
             }
         }">

        <!-- Step 1: Choose Provider -->
        <div x-show="step === 1 && !success">
            <p class="text-slate-500 text-lg mb-8 text-center">Select one of your healthcare providers to book a visit.</p>

            <div>
                <label class="block text-slate-900 font-bold text-xl mb-4 px-2">Who would you like to see?</label>
                <div class="flex flex-col gap-3">
                    @forelse($providers as $provider)
                        <label class="cursor-pointer" @click="selectedProvider = {{ $provider->id }}; step = 2">
                            <div class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center gap-5 transition-all hover:border-blue-300"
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
                                        <p class="text-slate-400 text-sm mt-1">📍 {{ $provider->location }}</p>
                                    @endif
                                </div>
                                <!-- Arrow indicator -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-400">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </div>
                        </label>
                    @empty
                        <div class="bg-[#F1F5F9] border border-dashed border-slate-300 rounded-3xl p-8 text-center">
                            <p class="text-slate-500 text-lg font-medium">No healthcare providers configured.</p>
                            <p class="text-slate-400 text-sm mt-2">Please ask your support person to add providers.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Step 2: Choose Date & Time -->
        <form x-ref="bookingForm" x-show="step === 2 && !success" method="POST" @submit.prevent="submitForm()">
            @csrf
            <input type="hidden" name="provider_id" :value="selectedProvider">

            <!-- Back button -->
            <button type="button" @click="step = 1; error = null"
                    class="flex items-center gap-2 text-[#3063E6] font-medium text-base mb-6 hover:underline">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                Back
            </button>

            <p class="text-slate-900 font-bold text-xl mb-6">When would you like to visit?</p>

            <!-- Date Picker -->
            <div class="mb-5">
                <label class="block text-slate-700 font-medium text-base mb-2" for="appt-date">Date</label>
                <input type="date" id="appt-date" name="date" required
                       min="{{ now()->toDateString() }}"
                       class="w-full h-14 px-5 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white">
            </div>

            <!-- Time Picker -->
            <div class="mb-5">
                <label class="block text-slate-700 font-medium text-base mb-2" for="appt-time">Time</label>
                <select id="appt-time" name="time" required
                        class="w-full h-14 px-5 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white">
                    <option value="" disabled selected>Select a time</option>
                    <option value="8:00 AM">8:00 AM</option>
                    <option value="8:30 AM">8:30 AM</option>
                    <option value="9:00 AM">9:00 AM</option>
                    <option value="9:30 AM">9:30 AM</option>
                    <option value="10:00 AM">10:00 AM</option>
                    <option value="10:30 AM">10:30 AM</option>
                    <option value="11:00 AM">11:00 AM</option>
                    <option value="11:30 AM">11:30 AM</option>
                    <option value="12:00 PM">12:00 PM</option>
                    <option value="1:00 PM">1:00 PM</option>
                    <option value="1:30 PM">1:30 PM</option>
                    <option value="2:00 PM">2:00 PM</option>
                    <option value="2:30 PM">2:30 PM</option>
                    <option value="3:00 PM">3:00 PM</option>
                    <option value="3:30 PM">3:30 PM</option>
                    <option value="4:00 PM">4:00 PM</option>
                    <option value="4:30 PM">4:30 PM</option>
                </select>
            </div>

            <!-- Optional Notes -->
            <div class="mb-8">
                <label class="block text-slate-700 font-medium text-base mb-2" for="appt-notes">Notes (optional)</label>
                <textarea id="appt-notes" name="notes" rows="3" placeholder="Any special requests or information for the doctor..."
                          class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white resize-none"></textarea>
            </div>

            <!-- Error Message -->
            <p x-show="error" x-text="error" class="text-red-600 text-base font-medium mb-4 text-center" style="display: none;"></p>

            <button type="submit"
                    class="w-full h-16 bg-[#3063E6] text-white rounded-2xl font-normal text-xl shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] hover:bg-blue-700 transition flex items-center justify-center gap-3"
                    :class="loading ? 'opacity-60 cursor-not-allowed' : ''"
                    :disabled="loading">
                <span x-show="!loading">Confirm Booking</span>
                <span x-show="loading" style="display: none;" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Booking...
                </span>
            </button>
        </form>

        <!-- Success State -->
        <div x-show="success" style="display: none;" class="text-center py-12">
            <div class="w-24 h-24 bg-green-100 text-[#1FA84A] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <h3 class="text-slate-900 text-2xl font-bold mb-2">Appointment Booked!</h3>
            <p class="text-slate-500 text-lg mb-8">Your appointment has been confirmed successfully.</p>
            <a href="{{ route('user.appointments') }}"
               class="inline-block bg-[#3063E6] text-white px-10 py-4 rounded-2xl font-normal text-lg hover:bg-blue-700 transition">
                View Appointments
            </a>
        </div>
    </div>

    </div> {{-- end struggleDetector wrapper --}}

    <x-bottom-nav role="user" active="appts" />
</x-app-layout>
