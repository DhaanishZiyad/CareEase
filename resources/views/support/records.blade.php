<x-app-layout>
    <!-- Blue Header -->
    <x-blue-header title="Medical Records" subtitle="Manage test results, prescriptions, etc." role="support" active="home" :managedUser="$managedUser" />

    <!-- Main Content -->
    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-slate-900 text-2xl font-bold">Records</h2>
            <button class="hidden sm:flex h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-base px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                </svg>
                Upload Record
            </button>
        </div>

        <div class="flex flex-col gap-4 mb-10">
            @forelse($records as $record)
                <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-5 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-[#F0F4FC] text-[#3063E6] rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-xl">{{ $record->title }}</h4>
                            <p class="text-slate-700 text-sm font-medium uppercase tracking-wide">{{ $record->category ?? 'General' }}</p>
                            <p class="text-slate-500 text-sm mt-1">Uploaded {{ $record->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button class="flex-1 md:flex-none md:w-28 h-12 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-normal rounded-xl transition flex items-center justify-center gap-2">
                            View
                        </button>
                        <button class="flex-1 md:flex-none md:w-28 h-12 bg-white border border-red-300 hover:bg-red-50 text-red-600 font-normal rounded-xl transition flex items-center justify-center gap-2">
                            Delete
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-[#F1F5F9] rounded-2xl border border-dashed border-slate-300">
                    <p class="text-slate-500 mb-4">No medical records uploaded yet.</p>
                </div>
            @endforelse
        </div>

        <!-- Floating Upload Button (Mobile) -->
        <button class="sm:hidden fixed bottom-[110px] right-6 z-40 h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-normal text-lg px-6 rounded-xl flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
            </svg>
            Upload
        </button>
    </div>

    <!-- Active doesn't strictly match the bottom nav predefined ones if we don't have it there, we can pass null or home to keep it clean -->
    <x-bottom-nav role="support" active="home" />
</x-app-layout>
