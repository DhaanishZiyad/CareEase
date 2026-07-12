<x-app-layout>
    <!-- Blue Header -->
    <x-blue-header title="Providers" subtitle="Manage healthcare providers" role="support" active="providers" :managedUser="$managedUser" />

    <!-- Main Content -->
    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-slate-900 text-2xl font-bold">Healthcare Providers</h2>
            <button class="hidden sm:flex h-12 bg-[#1FA84A] hover:bg-green-700 text-white font-normal text-base px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Provider
            </button>
        </div>

        <div class="flex flex-col gap-4 mb-10">
            @forelse($providers as $provider)
                <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-5 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-[#EAF7ED] text-[#1FA84A] rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-xl">{{ $provider->name }}</h4>
                            <p class="text-slate-700 text-base font-medium">{{ $provider->specialty }}</p>
                            @if($provider->location)
                                <p class="text-slate-500 text-sm mt-1">{{ $provider->location }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex-1 md:flex-none md:w-28 h-12 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-normal rounded-xl transition">Edit</button>
                        <button class="flex-1 md:flex-none md:w-28 h-12 bg-white border border-red-300 hover:bg-red-50 text-red-600 font-normal rounded-xl transition">Remove</button>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-[#F1F5F9] rounded-2xl border border-dashed border-slate-300">
                    <p class="text-slate-500 mb-4">No healthcare providers added yet.</p>
                    <button class="sm:hidden text-[#1FA84A] font-normal text-lg flex items-center justify-center gap-2 mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Provider
                    </button>
                </div>
            @endforelse
        </div>

        <!-- Floating Add Button (Mobile) -->
        <button class="sm:hidden fixed bottom-[110px] right-6 z-40 h-14 bg-[#1FA84A] hover:bg-green-700 text-white font-normal text-lg px-6 rounded-xl flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add
        </button>
    </div>

    <!-- Active doesn't strictly match the bottom nav predefined ones if we don't have it there, we can pass null or home to keep it clean -->
    <x-bottom-nav role="support" active="home" />
</x-app-layout>
