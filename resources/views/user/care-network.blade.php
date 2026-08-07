<x-app-layout>
    <x-blue-header title="Care Network" subtitle="Linked support person" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8 text-center flex flex-col items-center justify-center min-h-[50vh]">
        
        <div class="w-20 h-20 bg-blue-50 text-[#3063E6] rounded-full flex items-center justify-center mb-6 shadow-inner">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
        </div>
        
        <h2 class="text-slate-900 text-2xl font-extrabold mb-2">Care Network</h2>
        <p class="text-slate-500 font-medium text-lg leading-relaxed max-w-sm mb-10">
            This feature is coming soon! You will be able to manage your linked support persons here.
        </p>
        
        <a href="{{ route('user.more') }}" class="px-8 py-3.5 bg-white border-2 border-slate-200 hover:border-slate-300 text-slate-700 font-bold rounded-xl transition shadow-sm">
            Go Back
        </a>
    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
