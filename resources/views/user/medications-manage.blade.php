<x-app-layout>
    <x-page-header title="My Medications" :backUrl="route('user.medications')" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">

        {{-- Success flash --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-2 border-green-200 text-green-800 rounded-2xl px-5 py-4 font-medium text-base">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page title + Add button --}}
        <div class="flex justify-end mb-8">
            <a href="{{ route('user.medications.create') }}"
               class="inline-flex w-full sm:w-auto items-center justify-center gap-2 h-14 sm:h-11 px-5 bg-[#3063E6] hover:bg-blue-700 text-white font-bold text-lg sm:text-base rounded-2xl sm:rounded-xl shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 sm:w-4 sm:h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Medication
            </a>
        </div>

        {{-- Medication cards --}}
        @forelse($medications as $med)
            <div class="bg-white border-2 {{ $med->status === 'active' ? 'border-blue-100' : 'border-slate-200 opacity-60' }} rounded-2xl p-5 shadow-sm mb-4">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-grow">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-slate-900 font-bold text-xl">{{ $med->name }}</h3>
                            @if($med->status !== 'active')
                                <span class="text-xs font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">Stopped</span>
                            @endif
                        </div>
                        <p class="text-slate-600 font-medium text-base">{{ $med->dosage_amount }} {{ $med->dosage_type }}</p>

                        {{-- Times --}}
                        @if($med->times && count($med->times))
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach($med->times as $time)
                                    <span class="bg-blue-50 text-[#3063E6] font-bold text-sm px-3 py-1 rounded-full">{{ $time }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Days --}}
                        @if($med->days && count($med->days))
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach(['Sun','Mon','Tue','Wed','Thur','Fri','Sat'] as $day)
                                    <span class="text-xs font-bold px-2 py-1 rounded-lg {{ in_array($day, $med->days) ? 'bg-[#3063E6] text-white' : 'bg-slate-100 text-slate-400' }}">
                                        {{ $day }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-2 flex-shrink-0">
                        <a href="{{ route('user.medications.edit', $med) }}"
                           class="h-10 w-10 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl flex items-center justify-center transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                        </a>

                        @if($med->status === 'active')
                        <form method="POST" action="{{ route('user.medications.destroy', $med) }}"
                              x-data
                              @submit.prevent="$dispatch('dialog', {
                                  title: 'Stop this medication?',
                                  message: '{{ addslashes($med->name) }} will be removed from your daily schedule. You can always add it back later.',
                                  type: 'warning',
                                  confirmText: 'Keep it',
                                  cancelText: 'Yes, Stop',
                                  onCancel: () => $el.submit()
                              })">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="h-10 w-10 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl flex items-center justify-center transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center text-center py-16">
                <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mb-6 shadow-sm border border-slate-100">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-10 h-10">
                        <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="m8.5 8.5 7 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="text-slate-900 text-2xl font-extrabold mb-2">No medications yet</h3>
                <p class="text-slate-500 font-medium text-lg mb-8">Add your first medication to start tracking it.</p>
                <a href="{{ route('user.medications.create') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 bg-[#3063E6] hover:bg-blue-700 text-white font-bold text-lg rounded-2xl shadow-lg shadow-blue-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Medication
                </a>
            </div>
        @endforelse

    </div>

    <x-bottom-nav role="user" active="meds" />
</x-app-layout>
