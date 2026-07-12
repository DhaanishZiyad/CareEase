<x-app-layout>
    <!-- Blue Header -->
    <x-blue-header title="Your Medications" subtitle="How can we help you today?" role="support" active="meds" :managedUser="$managedUser" />

    <!-- Main Content -->
    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        
        <!-- Search and Add Meds row -->
        <div class="flex gap-4 mb-8">
            <div class="relative flex-grow">
                <input type="text" placeholder="Search" class="w-full h-12 md:h-14 pl-5 pr-4 rounded-full border border-slate-800 bg-transparent focus:outline-none focus:ring-0 focus:border-[#3063E6] text-slate-800 placeholder-slate-700 text-lg transition shadow-sm">
            </div>
            <a href="{{ route('support.medications.create') }}" class="hidden sm:flex h-12 md:h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-lg px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Meds
            </a>
        </div>

        <!-- Medications List -->
        <div class="flex flex-col w-full">
            @forelse($medications as $medication)
                <x-medication-item :medication="$medication" role="support" />
            @empty
                <p class="text-slate-500 text-center py-8">No medications configured yet.</p>
            @endforelse
        </div>
        
        <!-- Floating Add Meds (Mobile) -->
        <a href="{{ route('support.medications.create') }}" class="sm:hidden fixed bottom-[110px] right-6 z-40 h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-lg px-6 rounded-xl flex items-center justify-center gap-2 shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Meds
        </a>
    </div>

    <x-bottom-nav role="support" active="meds" />
</x-app-layout>
