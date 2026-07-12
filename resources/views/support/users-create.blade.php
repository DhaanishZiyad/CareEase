<x-app-layout>
    <x-page-header title="Add New User" :backUrl="route('support.select-user')" />

    <div class="px-6 md:px-10 lg:px-16 max-w-xl mx-auto pb-32">
        <p class="text-slate-500 text-base mb-8 text-center">Create a new account for the person you are caring for. They will be automatically linked to your support account.</p>

        <form method="POST" action="{{ route('support.users.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-slate-800 font-medium mb-2">Full Name</label>
                <input id="name" class="w-full h-14 px-5 rounded-xl border-2 border-slate-300 focus:border-[#3063E6] focus:ring-0 text-slate-900 transition outline-none" type="text" name="name" :value="old('name')" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-slate-800 font-medium mb-2">Email Address</label>
                <input id="email" class="w-full h-14 px-5 rounded-xl border-2 border-slate-300 focus:border-[#3063E6] focus:ring-0 text-slate-900 transition outline-none" type="email" name="email" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-slate-800 font-medium mb-2">Password</label>
                <input id="password" class="w-full h-14 px-5 rounded-xl border-2 border-slate-300 focus:border-[#3063E6] focus:ring-0 text-slate-900 transition outline-none" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-slate-800 font-medium mb-2">Confirm Password</label>
                <input id="password_confirmation" class="w-full h-14 px-5 rounded-xl border-2 border-slate-300 focus:border-[#3063E6] focus:ring-0 text-slate-900 transition outline-none" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="w-full h-14 mt-4 bg-[#3063E6] text-white rounded-xl font-normal text-lg hover:bg-blue-700 transition shadow-sm outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3063E6]">
                Create User
            </button>
        </form>
    </div>
</x-app-layout>
