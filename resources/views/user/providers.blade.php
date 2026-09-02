<x-app-layout>
    <x-page-header title="My Providers" :backUrl="route('user.more')" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8"
         x-data="{
             showForm: false,
             loading: false,
             error: null,
             form: { name: '', specialty: '', location: '' },

             submit() {
                 if (this.loading) return;
                 this.error = null;
                 this.loading = true;

                 fetch('{{ route('user.providers.store') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'Accept': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}'
                     },
                     body: JSON.stringify(this.form)
                 })
                 .then(res => res.json())
                 .then(data => {
                     this.loading = false;
                     if (data.success) {
                         window.location.reload();
                     } else {
                         this.error = data.message || 'Something went wrong.';
                     }
                 })
                 .catch(() => {
                     this.loading = false;
                     this.error = 'A network error occurred. Please try again.';
                 });
             },

             cancel() {
                 this.showForm = false;
                 this.form = { name: '', specialty: '', location: '' };
                 this.error = null;
             }
         }">

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-6 text-green-800 text-base font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- Section intro --}}
        <div class="mb-6">
            <p class="text-slate-500 font-medium text-base leading-relaxed">
                Your healthcare providers appear in the appointment booking form. Add or update them here.
            </p>
        </div>

        {{-- Provider list --}}
        <div class="flex flex-col gap-3 mb-6">
            @forelse($providers as $provider)
                <div class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-sm">
                    <div class="w-12 h-12 bg-[#EAF7ED] text-[#1FA84A] rounded-full flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <div class="flex-grow min-w-0">
                        <h4 class="text-slate-900 font-bold text-lg leading-tight truncate">{{ $provider->name }}</h4>
                        <p class="text-slate-600 font-medium text-sm mt-0.5">{{ $provider->specialty }}</p>
                        @if($provider->location)
                            <p class="text-slate-400 text-sm mt-0.5 truncate">{{ $provider->location }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <a href="{{ route('user.providers.edit', $provider) }}"
                           class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-[#3063E6] transition"
                           title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('user.providers.destroy', $provider) }}"
                              @submit.prevent="
                                  $dispatch('dialog', {
                                      title: 'Remove Provider?',
                                      message: 'Are you sure you want to remove <strong>{{ $provider->name }}</strong>? This will not affect existing appointments.',
                                      type: 'warning',
                                      confirmText: 'Yes, Remove',
                                      cancelText: 'Cancel',
                                      onConfirm: () => $el.submit()
                                  })
                              ">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-red-50 hover:text-red-500 transition"
                                    title="Remove">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-[#F1F5F9] border border-dashed border-slate-300 rounded-2xl p-8 text-center">
                    <div class="w-16 h-16 bg-slate-200 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <p class="text-slate-600 font-bold text-lg">No providers yet</p>
                    <p class="text-slate-400 text-sm mt-1">Add your doctors and clinics below to start booking appointments.</p>
                </div>
            @endforelse
        </div>

        {{-- Add Provider Button --}}
        <div x-show="!showForm">
            <button @click="showForm = true"
                    class="w-full h-14 border-2 border-dashed border-[#3063E6] text-[#3063E6] rounded-2xl font-bold text-base flex items-center justify-center gap-2 hover:bg-blue-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add a Provider
            </button>
        </div>

        {{-- Inline Add Form --}}
        <div x-show="showForm" x-transition.opacity.duration.200ms style="display:none;"
             class="bg-white border-2 border-[#3063E6] rounded-2xl p-6 shadow-sm">

            <h3 class="text-slate-900 font-bold text-xl mb-6">Add Provider</h3>

            <div class="flex flex-col gap-4">
                <div>
                    <label class="block text-slate-700 font-medium text-sm mb-1.5">Doctor / Clinic Name <span class="text-red-400">*</span></label>
                    <input type="text" x-model="form.name" placeholder="e.g. Dr. Ahmed Silva"
                           class="w-full h-13 px-4 py-3.5 rounded-xl border-2 border-slate-200 text-slate-900 text-base focus:outline-none focus:border-[#3063E6] transition bg-white">
                </div>
                <div>
                    <label class="block text-slate-700 font-medium text-sm mb-1.5">Specialty <span class="text-red-400">*</span></label>
                    <input type="text" x-model="form.specialty" placeholder="e.g. General Practice"
                           class="w-full h-13 px-4 py-3.5 rounded-xl border-2 border-slate-200 text-slate-900 text-base focus:outline-none focus:border-[#3063E6] transition bg-white">
                </div>
                <div>
                    <label class="block text-slate-700 font-medium text-sm mb-1.5">Location <span class="text-slate-400 font-normal">(optional)</span></label>
                    <input type="text" x-model="form.location" placeholder="e.g. City Hospital, Block A"
                           class="w-full h-13 px-4 py-3.5 rounded-xl border-2 border-slate-200 text-slate-900 text-base focus:outline-none focus:border-[#3063E6] transition bg-white">
                </div>

                <p x-show="error" x-text="error" class="text-red-600 text-sm font-medium" style="display:none;"></p>

                <div class="flex gap-3 mt-2">
                    <button @click="submit()"
                            :disabled="loading || !form.name.trim() || !form.specialty.trim()"
                            class="flex-1 h-13 bg-[#3063E6] text-white rounded-xl font-bold text-base transition flex items-center justify-center gap-2 shadow-sm"
                            :class="(loading || !form.name.trim() || !form.specialty.trim()) ? 'opacity-60 cursor-not-allowed' : 'hover:bg-blue-700'">
                        <span x-show="!loading">Save Provider</span>
                        <span x-show="loading" style="display:none;" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Saving...
                        </span>
                    </button>
                    <button @click="cancel()"
                            class="h-13 px-5 border-2 border-slate-200 text-slate-600 rounded-xl font-bold text-base hover:bg-slate-50 transition">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
