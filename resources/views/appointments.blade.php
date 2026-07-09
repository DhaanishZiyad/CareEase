<x-app-layout>
    <!-- Blue Header -->
    <div class="bg-[#3063E6] pt-12 pb-8 px-6 md:px-10 lg:px-16 w-full flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <!-- Title -->
        <div class="mb-6 sm:mb-0">
            <h1 class="text-white text-3xl font-bold mb-1">Your Appointments</h1>
            <p class="text-white text-base font-normal">See your upcoming visits</p>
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

            <!-- Meds -->
            <a href="{{ route('medications') }}" class="flex flex-col items-center justify-center px-2 py-2 cursor-pointer opacity-90 hover:opacity-100 transition">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white mb-1">
                  <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
                  <path d="m8.5 8.5 7 7"/>
                </svg>
                <span class="text-white text-xs font-medium">Meds</span>
            </a>

            <!-- Appts (Active) -->
            <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <span class="text-[#3063E6] text-xs font-semibold">Appts</span>
            </div>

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
        
        <!-- Upcoming Appointments Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-slate-900 text-2xl font-bold">Upcoming Appointments</h2>
            <!-- Book Appointment Button (Desktop Only) -->
            <button class="hidden sm:flex h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-medium text-base px-6 rounded-xl items-center justify-center gap-2 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Book Appointment
            </button>
        </div>

        <!-- Upcoming Cards List -->
        <div class="flex flex-col gap-4 mb-10">
            <!-- Card 1: Dr Silva -->
            <div class="bg-[#F0F4FC] border border-[#A4BCF5] rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-[#3063E6] text-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-slate-900 font-bold text-xl">Dr. Silva</h4>
                        <p class="text-slate-700 text-base font-medium">General Checkup</p>
                        <p class="text-slate-900 text-base mt-1">Today • 2:00 PM</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button class="flex-1 md:flex-none md:w-32 h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-medium rounded-xl shadow-sm transition">View</button>
                    <button class="flex-1 md:flex-none md:w-32 h-12 bg-[#DE0A0A] hover:bg-red-700 text-white font-medium rounded-xl shadow-sm transition">Cancel</button>
                </div>
            </div>

            <!-- Card 2: Dr Perera -->
            <div class="bg-[#EAF7ED] border border-[#1FA84A] rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-[#1FA84A] text-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-slate-900 font-bold text-xl">Dr. Perera</h4>
                        <p class="text-slate-700 text-base font-medium">Dental Cleaning</p>
                        <p class="text-slate-900 text-base mt-1">April 15 • 10:30 AM</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button class="flex-1 md:flex-none md:w-32 h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-medium rounded-xl shadow-sm transition">View</button>
                    <button class="flex-1 md:flex-none md:w-32 h-12 bg-[#DE0A0A] hover:bg-red-700 text-white font-medium rounded-xl shadow-sm transition">Cancel</button>
                </div>
            </div>
        </div>

        <!-- Past Appointments Header -->
        <div class="mb-6">
            <h2 class="text-slate-900 text-2xl font-bold">Past Appointments</h2>
        </div>

        <!-- Past Cards List -->
        <div class="flex flex-col gap-4">
            <!-- Card 3: Dr Silva Past -->
            <div class="bg-[#F1F5F9] border border-slate-300 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-[#94A3B8] text-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-slate-900 font-bold text-xl">Dr. Silva</h4>
                        <p class="text-slate-700 text-base font-medium">General Checkup</p>
                        <p class="text-slate-900 text-base mt-1">March 20 • Completed</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button class="w-full md:w-32 h-12 bg-[#3063E6] hover:bg-blue-700 text-white font-medium rounded-xl shadow-sm transition">View</button>
                </div>
            </div>
        </div>
        
        <!-- Floating Book Appointment Button (Mobile Only) -->
        <button class="sm:hidden fixed bottom-[110px] right-6 z-40 h-14 bg-[#3063E6] hover:bg-blue-700 text-white font-medium text-lg px-6 rounded-xl flex items-center justify-center gap-2 shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] hover:shadow-xl transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Book Appointment
        </button>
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

        <!-- Meds -->
        <a href="{{ route('medications') }}" class="flex flex-col items-center justify-center cursor-pointer opacity-80 hover:opacity-100 transition w-16">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-white mb-1">
              <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>
              <path d="m8.5 8.5 7 7"/>
            </svg>
            <span class="text-white text-[10px] font-medium">Meds</span>
        </a>

        <!-- Appts (Active) -->
        <div class="flex flex-col items-center justify-center bg-white rounded-xl px-4 py-2 cursor-pointer shadow-sm w-16">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-[#3063E6] mb-1">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span class="text-[#3063E6] text-[10px] font-bold">Appts</span>
        </div>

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
