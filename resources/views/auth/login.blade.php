<x-guest-layout>
    <!-- Back Button -->
    <div class="absolute top-6 left-6 md:top-10 md:left-10">
        <a href="{{ route('home') }}" aria-label="Back" class="text-slate-800 hover:text-[#3063E6] hover:bg-slate-100 transition inline-flex items-center justify-center w-12 h-12 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
    </div>

    <!-- Main Content Container -->
    <div class="w-full max-w-sm mt-16 md:mt-20">
        <!-- Heading -->
        <h2 class="text-2xl md:text-3xl font-bold text-center text-slate-900 mb-10 tracking-tight">Welcome Back</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                    Email Address
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                    class="w-full px-5 py-4 rounded-full border-2 border-slate-300 bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-500">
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
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="current-password" 
                        class="w-full px-5 py-4 pr-12 rounded-full border-2 border-slate-300 bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-500">
                    
                    <!-- Eye Icon for toggling visibility -->
                    <button type="button" class="absolute inset-y-0 right-1 px-4 flex items-center text-slate-600 hover:text-slate-900 focus:outline-none" aria-label="Show or hide password" onclick="togglePasswordVisibility()">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-center mt-2">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="w-6 h-6 rounded-full border-2 border-slate-400 text-[#3063E6] shadow-sm focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA] bg-transparent" name="remember">
                    <span class="ms-3 text-base font-medium text-slate-700 group-hover:text-slate-900 transition">Remember Me</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col gap-4 mt-8">
                <!-- Login Button -->
                <button type="submit" class="w-full block bg-[#3063E6] text-white text-center py-4 rounded-full font-semibold text-lg shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                    Login
                </button>
                
                <!-- Forgot Password Button -->
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="w-full block bg-transparent border-2 border-[#3063E6] text-[#3063E6] text-center py-4 rounded-full font-semibold text-lg hover:bg-blue-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                        Forgot Password?
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Script for Password Toggle -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>
</x-guest-layout>


