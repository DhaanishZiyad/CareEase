<x-app-layout>
    <x-page-header title="Medical Records" :backUrl="route('user.dashboard')" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-6 text-green-800 text-base font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col gap-4">
            @forelse($records as $record)
                <div class="bg-white border-2 border-blue-100 rounded-2xl p-5 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-[#F0F4FC] text-[#3063E6] rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-xl">{{ $record->title }}</h4>
                            <div class="flex items-center gap-2 mt-1 flex-wrap">
                                @if($record->category)
                                    <span class="text-xs font-bold bg-blue-100 text-[#3063E6] px-2.5 py-0.5 rounded-full">{{ $record->category }}</span>
                                @endif
                                <span class="text-slate-400 text-sm">{{ strtoupper($record->file_type) }} • Uploaded {{ $record->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('user.records.download', $record) }}"
                       class="h-12 w-12 bg-[#F0F4FC] hover:bg-blue-100 text-[#3063E6] rounded-xl flex items-center justify-center transition flex-shrink-0"
                       title="Download {{ $record->title }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    </a>
                </div>
            @empty
                <div class="bg-[#F1F5F9] border border-dashed border-slate-300 rounded-3xl p-8 text-center">
                    <div class="w-16 h-16 bg-slate-200 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <p class="text-slate-500 text-lg font-medium">No medical records available.</p>
                    <p class="text-slate-400 text-sm mt-1">Your support person can upload records for you.</p>
                </div>
            @endforelse
        </div>
    </div>

    <x-bottom-nav role="user" active="home" />
</x-app-layout>
