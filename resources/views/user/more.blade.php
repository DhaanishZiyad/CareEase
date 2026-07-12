<x-app-layout>
    <x-blue-header title="More" subtitle="Settings & records" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">

        {{-- Medical Records Section --}}
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-slate-900 text-xl font-bold">Medical Records</h2>
                <a href="{{ route('user.records') }}" class="text-[#3063E6] font-medium text-sm hover:underline">View All</a>
            </div>

            @if($records->count() > 0)
                <div class="flex flex-col gap-3 mb-4">
                    @foreach($records->take(3) as $record)
                        <div class="bg-white border-2 border-blue-100 rounded-2xl p-4 flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 bg-[#F0F4FC] text-[#3063E6] rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-slate-900 font-bold text-base leading-tight">{{ $record->title }}</h4>
                                    @if($record->category)
                                        <span class="text-xs font-bold bg-blue-50 text-[#3063E6] px-2 py-0.5 rounded-full mt-1 inline-block">{{ $record->category }}</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('user.records.download', $record) }}"
                               class="h-10 w-10 bg-[#F0F4FC] hover:bg-blue-100 text-[#3063E6] rounded-xl flex items-center justify-center transition flex-shrink-0"
                               title="Download">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                            </a>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('user.records') }}"
                   class="w-full h-14 border-2 border-[#3063E6] text-[#3063E6] rounded-2xl font-normal text-lg flex items-center justify-center gap-2 hover:bg-blue-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    View All Records
                </a>
            @else
                <a href="{{ route('user.records') }}"
                   class="w-full h-14 border-2 border-[#3063E6] text-[#3063E6] rounded-2xl font-normal text-lg flex items-center justify-center gap-2 hover:bg-blue-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Medical Records
                </a>
            @endif
        </div>

        {{-- Divider --}}
        <div class="border-t border-slate-200 my-6"></div>

        {{-- Account Section --}}
        <div class="mb-6">
            <h2 class="text-slate-900 text-xl font-bold mb-4">Account</h2>
            <div class="flex flex-col gap-3">
                <a href="{{ route('profile.edit') }}"
                   class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center justify-between shadow-sm hover:border-blue-200 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 bg-slate-100 text-slate-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-slate-900 font-bold text-base">My Profile</p>
                            <p class="text-slate-500 text-sm">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-400">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Sign Out --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full h-14 border-2 border-red-200 text-red-600 rounded-2xl font-normal text-lg flex items-center justify-center gap-2 hover:bg-red-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                </svg>
                Sign Out
            </button>
        </form>
    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
