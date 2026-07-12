<x-app-layout>
    <div class="min-h-screen flex flex-col items-center justify-center px-6 py-12">
        
        <!-- Logo -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-extrabold tracking-tight">
                <span class="text-[#3063E6]">Care</span><span class="text-[#1FA84A]">Ease</span>
            </h1>
            <p class="text-slate-500 mt-2 text-sm">Support Person Dashboard</p>
        </div>

        <!-- Heading -->
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Select User</h2>
        <p class="text-slate-500 text-base mb-8 text-center max-w-md">Choose the person you would like to manage today.</p>

        <!-- Users List -->
        <div class="w-full max-w-md flex flex-col gap-4">
            @forelse($users as $user)
                <form method="POST" action="{{ route('support.select-user.store', $user) }}">
                    @csrf
                    <button type="submit" class="w-full bg-white border-2 border-slate-200 hover:border-[#3063E6] rounded-2xl p-5 flex items-center gap-4 transition-all hover:shadow-md group cursor-pointer text-left">
                        <div class="w-14 h-14 bg-[#3063E6] text-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm text-xl font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow">
                            <h3 class="text-slate-900 font-bold text-lg group-hover:text-[#3063E6] transition">{{ $user->name }}</h3>
                            <p class="text-slate-500 text-sm">{{ $user->email }}</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-slate-400 group-hover:text-[#3063E6] transition">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </form>
            @empty
                <div class="text-center py-12">
                    <p class="text-slate-500 mb-6">You don't have any users to manage yet.</p>
                </div>
            @endforelse

            <!-- Add New User -->
            <a href="{{ route('support.users.create') }}" class="w-full bg-[#F0F4FC] border-2 border-dashed border-[#3063E6] rounded-2xl p-5 flex items-center justify-center gap-3 transition-all hover:shadow-md hover:bg-blue-50 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 text-[#3063E6]">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span class="text-[#3063E6] font-semibold text-lg">Add New User</span>
            </a>
        </div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button type="submit" class="text-slate-500 hover:text-[#3063E6] text-sm font-normal transition">Log Out</button>
        </form>
    </div>
</x-app-layout>
