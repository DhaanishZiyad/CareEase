{{--
    Accessibility Prompt Component
    Listens for the 'struggle-detected' event and shows a dismissible
    bottom-sheet style prompt consistent with CareEase's Tailwind styling.
    Registered in app.blade.php alongside x-dialog.
--}}
<div x-data="accessibilityPrompt()"
     x-show="visible"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-4"
     style="display: none;"
     class="fixed bottom-24 sm:bottom-6 left-1/2 -translate-x-1/2 z-50 w-full max-w-sm px-4 sm:px-0"
     role="dialog"
     aria-label="Accessibility assistance">

    <div class="bg-white border-2 border-[#3063E6] rounded-3xl shadow-2xl shadow-blue-200/60 p-6">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-[#F0F4FC] text-[#3063E6] rounded-full flex items-center justify-center flex-shrink-0">
                    {{-- Accessibility figure icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm0 1.5v6m0-6h5.25m-5.25 0H6.75m5.25 6L15 21m-3-6.5L9 21" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-slate-900 font-bold text-lg leading-tight">Need some help?</h3>
                    <p class="text-slate-500 font-medium text-sm mt-0.5">CareEase can make things easier.</p>
                </div>
            </div>
            <button @click="dismiss()"
                    aria-label="Dismiss"
                    class="text-slate-400 hover:text-slate-600 transition flex-shrink-0 -mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Action buttons --}}
        <div class="flex flex-col gap-3">
            <button @click="enableLargeText(); visible = false;"
                    :class="largeTextEnabled ? 'border-[#3063E6] bg-[#F0F4FC] text-[#3063E6]' : 'border-slate-200 bg-white text-slate-800 hover:border-blue-200'"
                    class="w-full flex items-center gap-3 px-4 py-3.5 border-2 rounded-2xl font-bold text-base transition text-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 14.25h6.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H3v13.5Zm13.5 0h6.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H13.5v13.5Z" />
                </svg>
                <span>Enlarge text &amp; buttons</span>
                <span x-show="largeTextEnabled" style="display:none;" class="ml-auto text-xs font-bold text-[#3063E6]">On</span>
            </button>

            <button @click="enableVoice(); visible = false;"
                    :class="voiceEnabled ? 'border-[#3063E6] bg-[#F0F4FC] text-[#3063E6]' : 'border-slate-200 bg-white text-slate-800 hover:border-blue-200'"
                    class="w-full flex items-center gap-3 px-4 py-3.5 border-2 rounded-2xl font-bold text-base transition text-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                </svg>
                <span>Enable voice guidance</span>
                <span x-show="voiceEnabled" style="display:none;" class="ml-auto text-xs font-bold text-[#3063E6]">On</span>
            </button>

            <button @click="dismiss()"
                    class="w-full px-4 py-3 text-slate-400 font-medium text-sm hover:text-slate-600 transition">
                No thanks
            </button>
        </div>
    </div>
</div>
