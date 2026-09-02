<x-app-layout>
    <x-blue-header title="Accessibility" subtitle="Personalise your experience" role="user" active="more" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full pt-8"
         x-data="{
             largeText: sessionStorage.getItem('ce_large_text') === 'true',
             voice:     sessionStorage.getItem('ce_voice')      === 'true',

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

             toggleVoice() {
                 this.voice = !this.voice;
                 if (this.voice) {
                     sessionStorage.setItem('ce_voice', 'true');
                     if ('speechSynthesis' in window) {
                         const u = new SpeechSynthesisUtterance('Voice guidance is now enabled.');
                         u.rate = 0.9;
                         window.speechSynthesis.speak(u);
                     }
                 } else {
                     sessionStorage.removeItem('ce_voice');
                     if ('speechSynthesis' in window) window.speechSynthesis.cancel();
                 }
             },

             resetAll() {
                 this.largeText = false;
                 this.voice     = false;
                 sessionStorage.removeItem('ce_large_text');
                 sessionStorage.removeItem('ce_voice');
                 sessionStorage.removeItem('ce_prompt_dismissed');
                 document.documentElement.classList.remove('ce-large-text');
                 if ('speechSynthesis' in window) window.speechSynthesis.cancel();
             }
         }">
        
        <div class="mb-8">
            <a href="{{ route('user.more') }}" class="text-slate-400 font-bold text-sm flex items-center gap-1.5 w-max hover:text-slate-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
        </div>
        
        <div class="mb-8">
            <h2 class="text-slate-900 text-3xl font-extrabold tracking-tight mb-2">Accessibility</h2>
            <p class="text-slate-500 font-medium text-lg leading-relaxed">
                Adjust how CareEase looks and sounds to suit your needs.
            </p>
        </div>

        <div class="flex flex-col gap-4 mb-10">
            
            {{-- Large Text Toggle --}}
            <button @click="toggleLargeText()"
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
                    <p class="text-slate-500 font-medium text-sm mt-0.5">Increase text size and touch targets across the app.</p>
                </div>
                {{-- Toggle pill --}}
                <div class="flex-shrink-0 w-12 h-7 rounded-full transition-colors flex items-center px-1"
                     :class="largeText ? 'bg-[#3063E6]' : 'bg-slate-200'">
                    <div class="w-5 h-5 bg-white rounded-full shadow transition-transform"
                         :class="largeText ? 'translate-x-5' : 'translate-x-0'"></div>
                </div>
            </button>

            {{-- Voice Guidance Toggle --}}
            <button @click="toggleVoice()"
                    :class="voice
                        ? 'border-[#3063E6] bg-[#F0F4FC]'
                        : 'border-slate-200 bg-white hover:border-blue-200'"
                    class="w-full border-2 rounded-2xl p-5 flex items-center gap-4 shadow-sm transition text-left">
                <div :class="voice ? 'bg-[#3063E6] text-white' : 'bg-slate-100 text-slate-500'"
                     class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-lg" :class="voice ? 'text-[#3063E6]' : 'text-slate-900'">Voice Guidance</h3>
                    <p class="text-slate-500 font-medium text-sm mt-0.5">Have important screen information read aloud to you.</p>
                </div>
                {{-- Toggle pill --}}
                <div class="flex-shrink-0 w-12 h-7 rounded-full transition-colors flex items-center px-1"
                     :class="voice ? 'bg-[#3063E6]' : 'bg-slate-200'">
                    <div class="w-5 h-5 bg-white rounded-full shadow transition-transform"
                         :class="voice ? 'translate-x-5' : 'translate-x-0'"></div>
                </div>
            </button>

            {{-- High Contrast — placeholder, not yet implemented --}}
            <div class="border-2 border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-sm opacity-50 cursor-not-allowed bg-white">
                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <h3 class="text-slate-500 font-bold text-lg">High Contrast</h3>
                    <p class="text-slate-400 font-medium text-sm mt-0.5">Coming soon — enhances colour differences for better visibility.</p>
                </div>
                <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full flex-shrink-0">Soon</span>
            </div>

        </div>

        {{-- Reset all --}}
        <button @click="resetAll()"
                class="w-full border-2 border-red-200 text-red-500 rounded-2xl py-4 font-bold text-base hover:bg-red-50 transition">
            Reset All Accessibility Settings
        </button>

    </div>

    <x-bottom-nav role="user" active="more" />
</x-app-layout>
