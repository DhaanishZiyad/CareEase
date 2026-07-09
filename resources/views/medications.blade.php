<x-app-layout>
    <!-- Blue Header -->
    <div class="bg-[#3063E6] pt-12 pb-8 px-6 md:px-10 lg:px-16 w-full flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <!-- Title -->
        <div class="mb-6 sm:mb-0">
            <h1 class="text-white text-3xl font-bold mb-1">Your Medications</h1>
            <p class="text-white text-base font-normal">How can we help you today?</p>
        </div>

        <!-- Navigation Pills -->
        <div class="hidden sm:flex items-center gap-4 md:gap-6">
            <!-- Home -->
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center px-2 py-2 cursor-pointer opacity-90 hover:opacity-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span class="text-white text-xs font-medium">Home</span>
            </a>

            <!-- Meds (Active) -->
            <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#3063E6] mb-1">
                  <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                  <path d="m8.5 8.5 7 7"/>
                </svg>
                <span class="text-[#3063E6] text-xs font-semibold">Meds</span>
            </div>

            <!-- Appts -->
            <a href="{{ route('appointments') }}" class="flex flex-col items-center justify-center px-2 py-2 cursor-pointer opacity-90 hover:opacity-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <span class="text-white text-xs font-medium">Appts</span>
            </a>

            <!-- More -->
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

    <!-- Main Content -->
    <div class="p-6 pb-40 sm:pb-6 md:p-10 lg:px-16 max-w-5xl mx-auto w-full">
        
        <!-- Search and Add Meds row -->
        <div class="flex gap-4 mb-8">
            <!-- Search Bar -->
            <div class="relative flex-grow">
                <input type="text" placeholder="Search" class="w-full h-12 md:h-14 pl-5 pr-4 rounded-full border border-slate-800 bg-transparent focus:outline-none focus:ring-0 focus:border-[#3063E6] text-slate-800 placeholder-slate-700 text-lg transition shadow-sm">
            </div>
            <!-- Add Meds Button (Desktop Only) -->
            <a href="{{ route('medications.create') }}" class="hidden sm:flex h-12 md:h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-medium text-lg px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Meds
            </a>
        </div>

        <!-- Medications List -->
        <div class="flex flex-col w-full">
            <!-- Item 1: Paracetamol -->
            <div x-data="{ expanded: false }" 
                 class="transition-all duration-300 overflow-hidden"
                 :class="expanded ? 'bg-[#F0F4FC] shadow-sm my-4 rounded-2xl border-2 border-blue-100' : 'border-b border-slate-300 rounded-none'">
                
                <!-- Header -->
                <div @click="expanded = !expanded" 
                     class="flex items-center justify-between cursor-pointer transition p-4 md:p-5"
                     :class="expanded ? '' : 'hover:bg-slate-50'">
                    <div class="flex items-center gap-4">
                        <!-- Icon Circle -->
                        <div class="flex items-center justify-center w-12 h-12 rounded-full flex-shrink-0 transition-colors"
                             :class="expanded ? 'bg-[#3063E6] text-white shadow-sm' : 'bg-transparent text-[#3063E6] -ml-2'">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7">
                              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                              <path d="m8.5 8.5 7 7"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-lg">Paracetamol 500mg</h4>
                            <p class="text-slate-700 text-base mt-0.5">1/2 tablet</p>
                        </div>
                    </div>
                    <div class="text-slate-900 transition-transform duration-300" :class="{'rotate-180': expanded}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" x-transition.opacity.duration.200ms style="display: none;" class="pb-5 px-4 md:px-5 flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="flex flex-col gap-3">
                        <div class="inline-block border border-[#3063E6] text-[#3063E6] rounded-full px-4 py-1 text-sm font-bold self-start bg-white shadow-sm">Upcoming</div>
                        <p class="text-slate-900 text-base">Next dose: <span class="font-bold">Today • 10:00 AM</span></p>
                    </div>
                    
                    <div class="flex gap-3 w-full md:w-auto">
                        <button @click.stop="window.location.href='{{ route('medications.edit') }}'" class="flex-1 md:flex-none md:px-10 bg-[#3063E6] text-white py-3.5 rounded-xl font-semibold shadow hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#F0F4FC]">Edit</button>
                        <button @click.stop="alert('Remove clicked')" class="flex-1 md:flex-none md:px-8 bg-[#DE0A0A] text-white py-3.5 rounded-xl font-semibold shadow hover:bg-red-700 transition focus:outline-none focus:ring-2 focus:ring-[#DE0A0A] focus:ring-offset-2 focus:ring-offset-[#F0F4FC]">Remove</button>
                    </div>
                </div>
            </div>

            <!-- Item 2: Vitamin D -->
            <div x-data="{ expanded: false }" 
                 class="transition-all duration-300 overflow-hidden"
                 :class="expanded ? 'bg-[#F0F4FC] shadow-sm my-4 rounded-2xl border-2 border-blue-100' : 'border-b border-slate-300 rounded-none'">
                
                <!-- Header -->
                <div @click="expanded = !expanded" 
                     class="flex items-center justify-between cursor-pointer transition p-4 md:p-5"
                     :class="expanded ? '' : 'hover:bg-slate-50'">
                    <div class="flex items-center gap-4">
                        <!-- Icon Circle -->
                        <div class="flex items-center justify-center w-12 h-12 rounded-full flex-shrink-0 transition-colors"
                             :class="expanded ? 'bg-[#3063E6] text-white shadow-sm' : 'bg-transparent text-[#3063E6] -ml-2'">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7">
                              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                              <path d="m8.5 8.5 7 7"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-slate-900 font-bold text-lg">Vitamin D</h4>
                            <p class="text-slate-700 text-base mt-0.5">1 tablet</p>
                        </div>
                    </div>
                    <div class="text-slate-900 transition-transform duration-300" :class="{'rotate-180': expanded}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" x-transition.opacity.duration.200ms style="display: none;" class="pb-5 px-4 md:px-5 flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="flex flex-col gap-3">
                        <div class="inline-block border border-[#3063E6] text-[#3063E6] rounded-full px-4 py-1 text-sm font-bold self-start bg-white shadow-sm">Upcoming</div>
                        <p class="text-slate-900 text-base">Next dose: <span class="font-bold">Today • 10:00 AM</span></p>
                    </div>
                    
                    <div class="flex gap-3 w-full md:w-auto">
                        <button @click.stop="window.location.href='{{ route('medications.edit') }}'" class="flex-1 md:flex-none md:px-10 bg-[#3063E6] text-white py-3.5 rounded-xl font-semibold shadow hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#F0F4FC]">Edit</button>
                        <button @click.stop="alert('Remove clicked')" class="flex-1 md:flex-none md:px-8 bg-[#DE0A0A] text-white py-3.5 rounded-xl font-semibold shadow hover:bg-red-700 transition focus:outline-none focus:ring-2 focus:ring-[#DE0A0A] focus:ring-offset-2 focus:ring-offset-[#F0F4FC]">Remove</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Add Meds Button (Mobile Only) -->
        <a href="{{ route('medications.create') }}" class="sm:hidden fixed bottom-[110px] right-6 z-40 h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-medium text-lg px-6 rounded-xl flex items-center justify-center gap-2 shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Meds
        </a>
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
        <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm w-16">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-[#3063E6] mb-1">
              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
              <path d="m8.5 8.5 7 7"/>
            </svg>
            <span class="text-[#3063E6] text-[10px] font-bold">Meds</span>
        </div>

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
