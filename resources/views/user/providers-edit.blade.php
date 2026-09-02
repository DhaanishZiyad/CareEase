<x-app-layout>
    <x-page-header title="Edit Provider" :backUrl="route('user.providers')" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">

        <form method="POST" action="{{ route('user.providers.update', $provider) }}">
            @csrf
            @method('PATCH')

            <div class="bg-white border-2 border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col gap-5">

                <div>
                    <label for="edit-name" class="block text-slate-700 font-medium text-sm mb-1.5">
                        Doctor / Clinic Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="edit-name" name="name"
                           value="{{ old('name', $provider->name) }}" required autofocus
                           class="w-full px-4 py-3.5 rounded-xl border-2 {{ $errors->has('name') ? 'border-red-400' : 'border-slate-200' }} text-slate-900 text-base focus:outline-none focus:border-[#3063E6] transition bg-white">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit-specialty" class="block text-slate-700 font-medium text-sm mb-1.5">
                        Specialty <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="edit-specialty" name="specialty"
                           value="{{ old('specialty', $provider->specialty) }}" required
                           class="w-full px-4 py-3.5 rounded-xl border-2 {{ $errors->has('specialty') ? 'border-red-400' : 'border-slate-200' }} text-slate-900 text-base focus:outline-none focus:border-[#3063E6] transition bg-white">
                    @error('specialty')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit-location" class="block text-slate-700 font-medium text-sm mb-1.5">
                        Location <span class="text-slate-400 font-normal">(optional)</span>
                    </label>
                    <input type="text" id="edit-location" name="location"
                           value="{{ old('location', $provider->location) }}"
                           class="w-full px-4 py-3.5 rounded-xl border-2 border-slate-200 text-slate-900 text-base focus:outline-none focus:border-[#3063E6] transition bg-white">
                </div>

            </div>

            <div class="mt-6">
                <button type="submit"
                        class="w-full h-14 bg-[#3063E6] hover:bg-blue-700 text-white rounded-2xl font-bold text-lg shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>

    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
