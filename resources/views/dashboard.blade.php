<x-app-layout>
    <!-- Blue Header -->
    <div class="bg-[#3063E6] pt-12 pb-8 px-6 md:px-10 lg:px-16 w-full flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <!-- Greeting -->
        <div class="mb-6 sm:mb-0">
            <h1 class="text-white text-3xl font-bold mb-1">Hello, {{ Auth::user()->name ?? 'Ben' }}</h1>
            <p class="text-white text-base font-normal">How can we help you today?</p>
        </div>

        <!-- Navigation Pills -->
        <div class="hidden sm:flex items-center gap-4 md:gap-6">
            <!-- Home (Active) -->
            <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span class="text-[#3063E6] text-xs font-semibold">Home</span>
            </div>

            <!-- Meds -->
            <a href="{{ route('medications') }}" class="flex flex-col items-center justify-center px-2 py-2 cursor-pointer opacity-90 hover:opacity-100 transition">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white mb-1">
                  <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                  <path d="m8.5 8.5 7 7"/>
                </svg>
                <span class="text-white text-xs font-medium">Meds</span>
            </a>

            <!-- Appts -->
            <a href="{{ route('appointments') }}" class="flex flex-col items-center justify-center px-2 py-2 cursor-pointer opacity-90 hover:opacity-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <span class="text-white text-xs font-medium">Appts</span>
            </a>

            <!-- More (Contains Logout so we don't get trapped) -->
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="flex flex-col items-center justify-center px-2 py-2 cursor-pointer opacity-90 hover:opacity-100 transition focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    <span class="text-white text-xs font-medium">More</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="p-6 pb-28 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        <!-- Next Medication Component -->
        <div x-data="{ expanded: false }" class="mb-10 relative">
            <!-- Original Card (Stays completely unchanged in shape/color) -->
            <div @click="expanded = !expanded" class="relative z-20 bg-[#F0F4FC] border-2 border-[#3063E6] rounded-xl p-5 flex items-center justify-between cursor-pointer shadow-sm hover:shadow-md transition">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 rounded-full bg-[#3063E6] flex items-center justify-center flex-shrink-0">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7 text-white">
                          <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                          <path d="m8.5 8.5 7 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-slate-900 font-semibold text-lg md:text-xl">Next Medication</h3>
                        <p class="text-slate-800 text-sm md:text-base font-medium mt-1">Today • 10:00 AM</p>
                        <p class="text-slate-500 text-sm md:text-base mt-0.5">In 35 minutes</p>
                    </div>
                </div>
                <!-- Chevron Arrow -->
                <div class="text-slate-900 transition-transform duration-300" :class="{ 'rotate-180': expanded }">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
            </div>

            <!-- Expanding Layer Below -->
            <div x-show="expanded" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 -translate-y-8"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-8"
                 style="display: none;" 
                 class="relative z-10 bg-white border-2 border-[#3063E6] border-t-0 rounded-b-xl px-5 pt-8 pb-5 -mt-4 shadow-md w-full">
                
                <!-- Medication List -->
                <div class="flex flex-col gap-3 mb-6 px-1">
                    <div>
                        <p class="text-slate-900 font-medium text-base">Paracetamol 500mg</p>
                        <p class="text-slate-500 text-sm mt-0.5">1/2 tablet</p>
                    </div>
                    
                    <!-- Inner Divider -->
                    <div class="h-px w-full bg-slate-300 my-1"></div>
                    
                    <div>
                        <p class="text-slate-900 font-medium text-base">Vitamin D</p>
                        <p class="text-slate-500 text-sm mt-0.5">1 tablet</p>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex justify-end">
                    <button @click.stop="expanded = false; alert('Medications marked as taken!')" class="bg-[#3063E6] hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-white">
                        Mark as Taken
                    </button>
                </div>
            </div>
        </div>

        <!-- Two Column Layout for Desktop -->
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-10">
            
            <!-- Quick Actions Section -->
            <div class="flex-1 lg:pr-10 lg:border-r border-slate-300">
                <h3 class="text-slate-900 font-bold text-xl md:text-2xl mb-6">Quick Actions</h3>
                
                <div class="grid grid-cols-2 gap-4 md:gap-6">
                    <!-- Add Medication -->
                    <div class="bg-[#3063E6] rounded-xl p-5 aspect-[4/3] sm:aspect-square flex flex-col justify-between cursor-pointer hover:bg-blue-700 shadow-md transition group">
                        <div class="self-end sm:self-center mt-1 sm:mt-4">
                            <!-- Pills icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-12 h-12 md:w-16 md:h-16 text-white group-hover:scale-110 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 10.5 19.5 5.25m-6 5.25 5.25-5.25m-5.25 5.25a2.625 2.625 0 0 0-3.712-3.712l-7.5 7.5a2.625 2.625 0 0 0 3.712 3.712l7.5-7.5Zm0 0a2.625 2.625 0 0 1 3.712 3.712l-7.5 7.5a2.625 2.625 0 0 1-3.712-3.712l7.5-7.5Z" />
                            </svg>
                        </div>
                        <span class="text-white font-medium text-base md:text-lg leading-tight mt-auto">Add<br>Medication</span>
                    </div>

                    <!-- Book Appointment -->
                    <div class="bg-[#3063E6] rounded-xl p-5 aspect-[4/3] sm:aspect-square flex flex-col justify-between cursor-pointer hover:bg-blue-700 shadow-md transition group">
                        <div class="self-end sm:self-center mt-1 sm:mt-4">
                            <!-- Medical Bag -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-12 h-12 md:w-16 md:h-16 text-white group-hover:scale-110 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                            </svg>
                        </div>
                        <span class="text-white font-medium text-base md:text-lg leading-tight mt-auto">Book<br>Appointment</span>
                    </div>

                    <!-- Upload Record -->
                    <div class="bg-[#3063E6] rounded-xl p-5 aspect-[4/3] sm:aspect-square flex flex-col justify-between cursor-pointer hover:bg-blue-700 shadow-md transition group">
                        <div class="self-end sm:self-center mt-1 sm:mt-4">
                            <!-- Document + -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-12 h-12 md:w-16 md:h-16 text-white group-hover:scale-110 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <span class="text-white font-medium text-base md:text-lg leading-tight mt-auto">Upload<br>Record</span>
                    </div>

                    <!-- Profile -->
                    <div class="bg-[#3063E6] rounded-xl p-5 aspect-[4/3] sm:aspect-square flex flex-col justify-between cursor-pointer hover:bg-blue-700 shadow-md transition group">
                        <div class="self-end sm:self-center mt-1 sm:mt-4">
                            <!-- User -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-12 h-12 md:w-16 md:h-16 text-white group-hover:scale-110 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </div>
                        <span class="text-white font-medium text-base md:text-lg leading-tight mt-auto">Profile</span>
                    </div>
                </div>
            </div>

            <!-- Emergency Section -->
            <div class="flex-1 mt-6 lg:mt-0 lg:pl-4">
                <div class="bg-[#FBEBEB] border-2 border-red-500 rounded-xl p-6 md:p-8 shadow-sm h-full flex flex-col justify-center">
                    <h3 class="text-slate-900 font-bold text-xl md:text-2xl mb-2">Emergency?</h3>
                    <p class="text-slate-600 text-sm md:text-base font-medium mb-8">Call emergency services immediately</p>
                    
                    <button class="w-full bg-[#DE0A0A] hover:bg-red-700 text-white font-semibold text-lg py-4 rounded-xl flex items-center justify-center gap-3 shadow transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.496-4.196-7.092-7.092l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                        Call 911
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Hidden on sm and above) -->
    <div class="sm:hidden fixed bottom-0 left-0 w-full bg-[#3063E6] flex justify-around items-center pt-4 pb-6 px-2 shadow-[0_-4px_10px_-1px_rgba(0,0,0,0.2)] z-50 border-t border-[#3063E6]">
        <!-- Home (Active) -->
        <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm w-16">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
              <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            <span class="text-[#3063E6] text-[10px] font-bold">Home</span>
        </div>

        <!-- Meds -->
        <a href="{{ route('medications') }}" class="flex flex-col items-center justify-center cursor-pointer opacity-80 hover:opacity-100 transition w-16">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white mb-1">
              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
              <path d="m8.5 8.5 7 7"/>
            </svg>
            <span class="text-white text-[10px] font-medium">Meds</span>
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
