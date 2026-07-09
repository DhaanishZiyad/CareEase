<x-guest-layout>
    <!-- Main Content Container -->
    <div class="w-full max-w-sm mt-16 md:mt-20">
        <!-- Heading -->
        <h2 class="text-2xl md:text-3xl font-bold text-center text-slate-900 mb-10 tracking-tight">Create Account</h2>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- STEP 1 -->
            <div id="step1" class="flex flex-col gap-6">
                <!-- Step 1 Back Button (Goes to Home) -->
                <div class="absolute top-6 left-6 md:top-10 md:left-10">
                    <a href="{{ route('home') }}" class="text-slate-800 hover:text-[#3063E6] transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </a>
                </div>

                <!-- Full Name -->
                <div>
                    <label for="name" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Full Name
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                        class="w-full px-5 py-4 rounded-full border-2 border-[#3063E6] bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Date of Birth (Using standard Date Picker as requested) -->
                <div>
                    <label for="dob" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        Date of Birth
                    </label>
                    <input id="dob" type="date" name="dob" required 
                        class="w-full px-5 py-4 rounded-full border-2 border-slate-300 bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400 font-medium cursor-pointer">
                </div>

                <!-- City -->
                <div>
                    <label for="city" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        City
                    </label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" required 
                        class="w-full px-5 py-4 rounded-full border-2 border-slate-300 bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400">
                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                </div>

                <!-- Next Button -->
                <div class="mt-6">
                    <button type="button" onclick="nextStep()" class="w-full block bg-[#3063E6] text-white text-center py-4 rounded-full font-semibold text-lg shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                        Next
                    </button>
                    
                    <!-- Pagination Dots -->
                    <div class="flex justify-center items-center gap-3 mt-6">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#3063E6]"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-slate-400"></div>
                    </div>
                </div>
            </div>

            <!-- STEP 2 -->
            <div id="step2" class="hidden flex-col gap-6">
                <!-- Step 2 Back Button (Goes back to Step 1) -->
                <div class="absolute top-6 left-6 md:top-10 md:left-10">
                    <button type="button" onclick="prevStep()" class="text-slate-800 hover:text-[#3063E6] transition focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </button>
                </div>
                
                <!-- Email Address -->
                <div>
                    <label for="email" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        Email Address
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                        class="w-full px-5 py-4 rounded-full border-2 border-[#3063E6] bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        Password
                    </label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" 
                        class="w-full px-5 py-4 rounded-full border-2 border-slate-300 bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        Confirm Password
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                        class="w-full px-5 py-4 rounded-full border-2 border-slate-300 bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Register Button -->
                <div class="mt-6">
                    <button type="submit" class="w-full block bg-[#3063E6] text-white text-center py-4 rounded-full font-semibold text-lg shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                        Register
                    </button>
                    
                    <!-- Pagination Dots -->
                    <div class="flex justify-center items-center gap-3 mt-6">
                        <div class="w-2.5 h-2.5 rounded-full bg-slate-400 cursor-pointer" onclick="prevStep()"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#3063E6]"></div>
                    </div>
                </div>
            </div>
            
        </form>
    </div>

    <script>
        function nextStep() {
            // Check HTML5 validity of Step 1 inputs before moving to step 2
            const nameInput = document.getElementById('name');
            const dobInput = document.getElementById('dob');
            const cityInput = document.getElementById('city');

            if (!nameInput.checkValidity()) {
                nameInput.reportValidity();
                return;
            }
            if (!dobInput.checkValidity()) {
                dobInput.reportValidity();
                return;
            }
            if (!cityInput.checkValidity()) {
                cityInput.reportValidity();
                return;
            }
            
            document.getElementById('step1').classList.remove('flex');
            document.getElementById('step1').classList.add('hidden');
            
            document.getElementById('step2').classList.remove('hidden');
            document.getElementById('step2').classList.add('flex');
        }

        function prevStep() {
            document.getElementById('step2').classList.remove('flex');
            document.getElementById('step2').classList.add('hidden');
            
            document.getElementById('step1').classList.remove('hidden');
            document.getElementById('step1').classList.add('flex');
        }
    </script>
</x-guest-layout>
