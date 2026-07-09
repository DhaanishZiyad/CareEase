<x-app-layout>
    @php
        $isEdit = $isEdit ?? false;
        $title = $isEdit ? 'Edit Medication' : 'Add Medication';
    @endphp

    <!-- Header -->
    <div class="pt-12 pb-6 w-full flex items-center justify-center relative px-6 md:px-10 lg:px-16">
        <a href="{{ route('medications') }}" class="absolute left-6 md:left-10 lg:left-16 text-slate-900 hover:text-[#3063E6] transition-colors p-2 -ml-2 rounded-full hover:bg-slate-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <h1 class="text-slate-900 text-xl md:text-2xl font-bold">{{ $title }}</h1>
    </div>

    <!-- Main Form Content -->
    <div class="pb-32 md:pb-12 w-full max-w-4xl mx-auto">
        <form action="{{ route('medications') }}" method="GET" class="w-full">
            
            <div class="md:grid md:grid-cols-2 md:gap-x-10 px-6 md:px-10 lg:px-16 relative">
                
                <!-- Desktop Vertical Divider (Hidden on mobile) -->
                <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-slate-300 transform -translate-x-1/2"></div>

                <!-- Left Column -->
                <div class="flex flex-col w-full md:pr-4">
                    
                    <!-- Medication Name -->
                    <div class="mb-8">
                        <div class="flex items-center gap-2 mb-3">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-slate-800">
                              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                              <path d="m8.5 8.5 7 7"/>
                            </svg>
                            <label class="text-slate-800 font-medium">Medication Name</label>
                        </div>
                        <input type="text" placeholder="Enter medication name" class="w-full h-12 px-5 rounded-full border-2 border-slate-400/60 bg-transparent focus:border-[#3063E6] focus:ring-0 text-slate-900 placeholder-slate-400 transition outline-none">
                    </div>

                    <!-- Time (On mobile this comes after dosage, on desktop it's under medication name. We will use order classes for mobile reordering) -->
                    <div class="mb-8 order-4 md:order-none">
                        <div class="flex items-center gap-2 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-800">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <label class="text-slate-800 font-medium">Time</label>
                        </div>
                        <div class="flex flex-col gap-3">
                            <!-- Time Select 1 -->
                            <div class="relative">
                                <select class="w-full h-12 px-5 rounded-full border-2 border-[#3063E6] text-slate-900 bg-white focus:ring-0 appearance-none font-medium text-center outline-none cursor-pointer pr-10">
                                    <option>10:00 AM</option>
                                    <option>02:00 PM</option>
                                    <option>08:00 PM</option>
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 text-slate-900">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </div>
                            </div>
                            <!-- Time Select 2 -->
                            <div class="relative">
                                <select class="w-full h-12 px-5 rounded-full border-2 border-[#3063E6] text-slate-900 bg-white focus:ring-0 appearance-none font-medium text-center outline-none cursor-pointer pr-10">
                                    <option>08:00 PM</option>
                                    <option>10:00 AM</option>
                                    <option>02:00 PM</option>
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 text-slate-900">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </div>
                            </div>
                            
                            <button type="button" class="w-full h-12 mt-1 bg-[#3063E6] text-white rounded-full flex items-center justify-center gap-2 font-medium hover:bg-blue-700 transition shadow-sm outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3063E6]">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Add Time
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Right Column -->
                <div class="flex flex-col w-full md:pl-4">
                    
                    <!-- Dosage (On mobile comes right after Name) -->
                    <div class="mb-8 order-2 md:order-none">
                        <div class="flex items-center gap-2 mb-3">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-slate-800">
                              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                              <path d="m8.5 8.5 7 7"/>
                            </svg>
                            <label class="text-slate-800 font-medium">Dosage</label>
                        </div>
                        <div class="flex gap-4">
                            <!-- Amount -->
                            <div class="relative w-24">
                                <select class="w-full h-12 px-4 rounded-full border-2 border-[#3063E6] text-slate-900 bg-white focus:ring-0 appearance-none font-medium outline-none cursor-pointer">
                                    <option>1</option>
                                    <option>2</option>
                                    <option>1/2</option>
                                </select>
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 text-slate-900">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </div>
                            </div>
                            <!-- Type -->
                            <div class="relative flex-grow">
                                <select class="w-full h-12 pl-6 pr-10 rounded-full border-2 border-[#3063E6] text-slate-900 bg-white focus:ring-0 appearance-none font-medium outline-none cursor-pointer">
                                    <option>Tablet</option>
                                    <option>Capsule</option>
                                    <option>Liquid (ml)</option>
                                </select>
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 text-slate-900">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Days -->
                    <div class="mb-8 order-5 md:order-none">
                        <div class="flex items-center gap-2 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-800">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            <label class="text-slate-800 font-medium">Days</label>
                        </div>
                        <div class="flex flex-wrap gap-2 md:gap-3 justify-start max-w-[280px] md:max-w-none mx-auto md:mx-0">
                            <button type="button" class="w-16 h-12 rounded-xl bg-[#3063E6] text-white font-medium shadow-sm hover:bg-blue-700 transition">Sun</button>
                            <button type="button" class="w-16 h-12 rounded-xl bg-[#3063E6] text-white font-medium shadow-sm hover:bg-blue-700 transition">Mon</button>
                            <button type="button" class="w-16 h-12 rounded-xl bg-[#3063E6] text-white font-medium shadow-sm hover:bg-blue-700 transition">Tue</button>
                            <button type="button" class="w-16 h-12 rounded-xl bg-white border border-[#3063E6] text-[#3063E6] font-medium shadow-sm hover:bg-blue-50 transition">Wed</button>
                            <button type="button" class="w-16 h-12 rounded-xl bg-white border border-[#3063E6] text-[#3063E6] font-medium shadow-sm hover:bg-blue-50 transition">Thur</button>
                            <button type="button" class="w-16 h-12 rounded-xl bg-white border border-[#3063E6] text-[#3063E6] font-medium shadow-sm hover:bg-blue-50 transition">Fri</button>
                            <button type="button" class="w-16 h-12 rounded-xl bg-white border border-[#3063E6] text-[#3063E6] font-medium shadow-sm hover:bg-blue-50 transition">Sat</button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-center md:justify-center gap-4 mt-8 mb-10 px-6 order-6 md:col-span-2">
                <button type="button" onclick="window.location.href='{{ route('medications') }}'" class="w-[140px] h-12 md:h-14 rounded-xl bg-white border border-[#3063E6] text-[#3063E6] font-semibold text-lg shadow-sm hover:bg-slate-50 transition outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3063E6]">Clear</button>
                <button type="submit" class="w-[140px] h-12 md:h-14 rounded-xl bg-[#3063E6] text-white font-semibold text-lg shadow-sm hover:bg-blue-700 transition outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3063E6]">Save</button>
            </div>

        </form>
    </div>

    <!-- Mobile Bottom Navigation (Hidden on sm and above) -->
    <div class="sm:hidden fixed bottom-0 left-0 w-full bg-[#3063E6] flex justify-around items-center pt-4 pb-6 px-2 shadow-[0_-4px_10px_-1px_rgba(0,0,0,0.2)] z-50 border-t border-[#3063E6]">
        <!-- Home -->
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center cursor-pointer opacity-80 hover:opacity-100 transition w-16">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
              <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            <span class="text-white text-[10px] font-medium">Home</span>
        </a>

        <!-- Meds (Active) -->
        <a href="{{ route('medications') }}" class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm w-16">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#3063E6] mb-1">
              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
              <path d="m8.5 8.5 7 7"/>
            </svg>
            <span class="text-[#3063E6] text-[10px] font-bold">Meds</span>
        </a>

        <!-- Appts -->
        <a href="{{ route('appointments') }}" class="flex flex-col items-center justify-center cursor-pointer opacity-80 hover:opacity-100 transition w-16">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span class="text-white text-[10px] font-medium">Appts</span>
        </a>

        <!-- More -->
        <form method="POST" action="{{ route('logout') }}" class="inline m-0 p-0 w-16">
            @csrf
            <button type="submit" class="flex flex-col items-center justify-center w-full cursor-pointer opacity-80 hover:opacity-100 transition focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span class="text-white text-[10px] font-medium">More</span>
            </button>
        </form>
    </div>
</x-app-layout>
