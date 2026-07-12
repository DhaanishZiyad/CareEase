<x-guest-layout>
    <!-- Main Content Container -->
    <div class="w-full max-w-sm mt-16 md:mt-20">
        <!-- Back Button -->
        <div class="absolute top-6 left-6 md:top-10 md:left-10">
            <a href="{{ route('home') }}" class="text-slate-800 hover:text-[#3063E6] transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
        </div>

        <!-- Heading -->
        <h2 class="text-2xl md:text-3xl font-bold text-center text-slate-900 mb-2 tracking-tight">Create Account</h2>
        <p class="text-center text-slate-500 mb-10 text-sm">Register as a Support Person to manage your loved one's healthcare.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="flex flex-col gap-6">
                <!-- Full Name -->
                <div>
                    <label for="name" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Full Name
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="w-full px-5 py-4 rounded-full border-2 border-[#3063E6] bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400"
                        placeholder="Enter your full name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        Email
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        class="w-full px-5 py-4 rounded-full border-2 border-[#3063E6] bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400"
                        placeholder="Enter your email">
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
                        class="w-full px-5 py-4 rounded-full border-2 border-[#3063E6] bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400"
                        placeholder="Create a password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="flex items-center gap-2 text-base font-medium text-slate-800 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        Confirm Password
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full px-5 py-4 rounded-full border-2 border-[#3063E6] bg-transparent focus:ring-0 focus:border-[#3063E6] text-slate-900 shadow-sm transition placeholder-slate-400"
                        placeholder="Confirm your password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-[#3063E6] text-white text-center py-4 rounded-full font-normal text-lg shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA] mt-2">
                    Create Account
                </button>

                <!-- Login Link -->
                <p class="text-center text-slate-500 text-base mt-2 mb-12">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-[#3063E6] font-normal hover:underline">Log In</a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
