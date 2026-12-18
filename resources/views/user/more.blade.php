<x-app-layout>
    <x-blue-header title="More" subtitle="Settings & records" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">

        {{-- Medical Records Section --}}
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-slate-900 text-xl font-bold">Medical Records</h2>
                <a href="{{ route('user.records') }}" class="text-[#3063E6] font-bold text-base min-h-12 inline-flex items-center px-2 hover:underline">View All</a>
            </div>

            @if($records->count() > 0)
                <div class="flex flex-col gap-3">
                    @foreach($records->take(2) as $record)
                        <a href="{{ route('user.records.show', $record) }}" class="block bg-white border-2 border-slate-200 hover:border-blue-200 rounded-2xl p-5 shadow-sm transition">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div>
                                    <h4 class="text-slate-900 font-bold text-lg leading-tight">{{ $record->title }}</h4>
                                    
                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        @if($record->category)
                                            <span class="text-sm font-bold bg-blue-50 text-[#3063E6] px-2 py-0.5 rounded-md">{{ $record->category }}</span>
                                        @endif
                                        <span class="text-sm font-semibold text-slate-500">
                                            {{ $record->record_date ? $record->record_date->format('F Y') : $record->created_at->format('F Y') }}
                                        </span>
                                    </div>
                                    
                                    @if($record->description)
                                        <p class="text-slate-600 text-sm mt-3 line-clamp-2 leading-relaxed">{{ $record->description }}</p>
                                    @endif
                                </div>
                                <div class="hidden sm:flex text-slate-500 self-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white border-2 border-slate-200 border-dashed rounded-2xl p-6 text-center shadow-sm">
                    <p class="text-slate-500 font-medium">No medical records available.</p>
                </div>
            @endif
        </div>

        {{-- Care Network Section --}}
        <div class="mb-8">
            <h2 class="text-slate-900 text-xl font-bold mb-4">Care Network</h2>
            <div class="flex flex-col gap-3">
                <a href="{{ route('user.providers') }}"
                   class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center justify-between shadow-sm hover:border-blue-200 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 bg-slate-100 text-slate-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-slate-900 font-bold text-lg">My Healthcare Providers</p>
                            <p class="text-slate-600 text-base">Doctors &amp; clinics for appointments</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-500">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Preferences Section --}}
        <div class="mb-8">
            <h2 class="text-slate-900 text-xl font-bold mb-4">Preferences</h2>
            <div class="flex flex-col gap-3">
                <a href="{{ route('user.preferences.accessibility') }}"
                   class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center justify-between shadow-sm hover:border-blue-200 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 bg-slate-100 text-slate-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm0 1.5v6m0-6h5.25m-5.25 0H6.75m5.25 6L15 21m-3-6.5L9 21" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-slate-900 font-bold text-lg">Accessibility</p>
                            <p class="text-slate-600 text-base">Text size and touch targets</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-500">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
                
                <a href="{{ route('user.preferences.settings') }}"
                   class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-center justify-between shadow-sm hover:border-blue-200 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 bg-slate-100 text-slate-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.528.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-slate-900 font-bold text-lg">App Settings</p>
                            <p class="text-slate-600 text-base">Notifications & preferences</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-500">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        </div>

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
                            <p class="text-slate-900 font-bold text-lg">My Profile</p>
                            <p class="text-slate-600 text-base">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-500">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Sign Out --}}
        <div class="mt-10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full h-14 border-2 border-red-200 text-red-700 rounded-2xl font-bold text-lg flex items-center justify-center gap-2 hover:bg-red-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    Sign Out
                </button>
            </form>
        </div>
        
    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
