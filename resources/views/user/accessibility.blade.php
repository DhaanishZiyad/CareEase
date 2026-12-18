<x-app-layout>
    <x-blue-header title="Accessibility" subtitle="Personalise your experience" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8"
         x-data="{
             largeText: sessionStorage.getItem('ce_large_text') === 'true',

             toggleLargeText() {
                 this.largeText = !this.largeText;
                 if (this.largeText) {
                     sessionStorage.setItem('ce_large_text', 'true');
                     document.documentElement.classList.add('ce-large-text');
                 } else {
                     sessionStorage.removeItem('ce_large_text');
                     document.documentElement.classList.remove('ce-large-text');
                 }
             },

             resetAll() {
                 this.largeText = false;
                 sessionStorage.removeItem('ce_large_text');
                 sessionStorage.removeItem('ce_prompt_dismissed');
                 document.documentElement.classList.remove('ce-large-text');
             }
         }">
        
        <div class="mb-8">
            <a href="{{ route('user.more') }}" class="inline-flex items-center gap-2 min-h-12 px-4 -ml-4 rounded-xl text-slate-700 font-bold text-lg hover:bg-slate-100 hover:text-slate-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
        </div>
        
        <div class="mb-8">
            <h2 class="text-slate-900 text-3xl font-extrabold tracking-tight mb-2">Accessibility</h2>
            <p class="text-slate-500 font-medium text-lg leading-relaxed">
                Adjust how CareEase looks to suit your needs.
            </p>
        </div>

        <div class="flex flex-col gap-4 mb-10">
            
            {{-- Large Text Toggle --}}
            <button @click="toggleLargeText()" type="button" role="switch" :aria-checked="largeText.toString()"
                    :class="largeText
                        ? 'border-[#3063E6] bg-[#F0F4FC]'
                        : 'border-slate-200 bg-white hover:border-blue-200'"
                    class="w-full border-2 rounded-2xl p-5 flex items-center gap-4 shadow-sm transition text-left">
                <div :class="largeText ? 'bg-[#3063E6] text-white' : 'bg-slate-100 text-slate-500'"
                     class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 14.25h6.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H3v13.5Zm13.5 0h6.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H13.5v13.5Z" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-lg" :class="largeText ? 'text-[#3063E6]' : 'text-slate-900'">Large Text</h3>
                    <p class="text-slate-600 font-medium text-base mt-0.5">Increase text size and touch targets across the app.</p>
                </div>
                {{-- Toggle pill --}}
                <div class="flex-shrink-0 w-14 h-8 rounded-full transition-colors flex items-center px-1"
                     :class="largeText ? 'bg-[#3063E6]' : 'bg-slate-200'">
                    <div class="w-6 h-6 bg-white rounded-full shadow transition-transform"
                         :class="largeText ? 'translate-x-6' : 'translate-x-0'"></div>
                </div>
            </button>

        </div>

        {{-- Reset all --}}
        <button @click="resetAll()"
                class="w-full border-2 border-red-200 text-red-700 rounded-2xl py-4 font-bold text-lg hover:bg-red-50 transition">
            Reset All Accessibility Settings
        </button>

    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
