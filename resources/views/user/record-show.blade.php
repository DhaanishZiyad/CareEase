<x-app-layout>
    <x-blue-header title="Record Details" subtitle="Medical Records" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">
        <div class="mb-8">
            <a href="{{ url()->previous() == route('user.more') ? route('user.more') : route('user.records') }}" class="inline-flex items-center gap-2 min-h-12 px-4 -ml-4 rounded-xl text-slate-700 font-bold text-lg hover:bg-slate-100 hover:text-slate-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
        </div>

        <div class="bg-white border-2 border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-14 h-14 bg-[#F0F4FC] text-[#3063E6] rounded-2xl flex items-center justify-center flex-shrink-0 shadow-sm mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-slate-900 font-extrabold text-2xl leading-tight">{{ $record->title }}</h2>
                    <p class="text-slate-500 font-medium text-lg mt-1">
                        {{ $record->record_date ? $record->record_date->format('F Y') : $record->created_at->format('F Y') }}
                    </p>
                </div>
            </div>

            <div class="border-t border-slate-100 my-6"></div>

            <div class="flex flex-col gap-5 mb-8">
                <div>
                    <h4 class="text-slate-500 font-bold text-sm tracking-wider uppercase mb-1">Category</h4>
                    <p class="text-slate-900 font-medium text-lg">{{ $record->category ?? 'General Record' }}</p>
                </div>

                @if($record->description)
                <div>
                    <h4 class="text-slate-500 font-bold text-sm tracking-wider uppercase mb-1">Description</h4>
                    <p class="text-slate-900 font-medium text-lg leading-relaxed">{{ $record->description }}</p>
                </div>
                @endif
                
                <div>
                    <h4 class="text-slate-500 font-bold text-sm tracking-wider uppercase mb-1">Uploaded By</h4>
                    <p class="text-slate-900 font-medium text-lg">{{ $record->uploader->name ?? 'System' }}</p>
                </div>
            </div>

            <a href="{{ route('user.records.download', $record) }}" class="w-full flex items-center justify-center gap-3 bg-[#3063E6] hover:bg-blue-700 text-white py-4 rounded-2xl font-bold text-xl shadow-lg shadow-blue-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                View / Download PDF
            </a>
        </div>

    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
