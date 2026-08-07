<x-app-layout>
    <x-blue-header title="Accessibility" subtitle="Personalise your experience" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8">
        
        <div class="mb-8">
            <a href="{{ route('user.more') }}" class="text-slate-400 font-bold text-sm flex items-center gap-1.5 w-max hover:text-slate-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
        </div>
        
        <div class="mb-8">
            <h2 class="text-slate-900 text-3xl font-extrabold tracking-tight mb-3">Accessibility</h2>
            <p class="text-slate-500 font-medium text-lg leading-relaxed">
                CareEase is designed with accessibility in mind. The following features are planned for future updates to help personalise your experience.
            </p>
        </div>

        <div class="flex flex-col gap-4">
            
            <div class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-start gap-4 shadow-sm opacity-60">
                <div class="w-12 h-12 bg-slate-100 text-slate-500 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 14.25h6.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H3v13.5Zm13.5 0h6.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H13.5v13.5Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-slate-900 font-bold text-lg">Large Text</h3>
                    <p class="text-slate-500 font-medium text-base mt-1">Increase the text size across the entire application for easier reading.</p>
                </div>
            </div>

            <div class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-start gap-4 shadow-sm opacity-60">
                <div class="w-12 h-12 bg-slate-100 text-slate-500 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-slate-900 font-bold text-lg">High Contrast</h3>
                    <p class="text-slate-500 font-medium text-base mt-1">Enhance colour differences to make buttons and text stand out clearly.</p>
                </div>
            </div>

            <div class="bg-white border-2 border-slate-200 rounded-2xl p-5 flex items-start gap-4 shadow-sm opacity-60">
                <div class="w-12 h-12 bg-slate-100 text-slate-500 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-slate-900 font-bold text-lg">Voice Guidance</h3>
                    <p class="text-slate-500 font-medium text-base mt-1">Have important screen information read aloud to you step-by-step.</p>
                </div>
            </div>

        </div>
    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
