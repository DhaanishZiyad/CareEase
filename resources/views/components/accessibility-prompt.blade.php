{{--
    Accessibility Prompt Component
    Shown when the struggle detector reports repeated errors or repeated
    back-navigation (adaptive mode only). Offers larger text and buttons with two
    equally large choices. Taps inside it are ignored by the struggle detector.
    Registered in app.blade.php alongside x-dialog.
--}}
<div x-data="accessibilityPrompt()"
     data-struggle-ignore
     x-show="visible"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-4"
     style="display: none;"
     class="fixed bottom-28 sm:bottom-6 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4 sm:px-0"
     role="dialog"
     aria-live="polite"
     aria-labelledby="ce-prompt-title">

    <div class="bg-white border-2 border-[#3063E6] rounded-3xl shadow-2xl shadow-blue-200/60 p-6">

        <div class="flex items-center gap-4 mb-5">
            <div class="w-14 h-14 bg-[#F0F4FC] text-[#3063E6] rounded-full flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm0 1.5v6m0-6h5.25m-5.25 0H6.75m5.25 6L15 21m-3-6.5L9 21" />
                </svg>
            </div>
            <div>
                <h3 id="ce-prompt-title" class="text-slate-900 font-extrabold text-2xl leading-tight">Having trouble?</h3>
                <p class="text-slate-700 font-medium text-lg mt-1 leading-snug" x-text="message"></p>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <button type="button"
                    @click="enableLargeText()"
                    class="w-full px-5 py-4 rounded-2xl bg-[#3063E6] hover:bg-blue-700 text-white font-bold text-xl transition shadow-md">
                Yes, make it bigger
            </button>

            <button type="button"
                    @click="dismiss()"
                    class="w-full px-5 py-4 rounded-2xl border-2 border-slate-300 bg-white text-slate-800 font-bold text-xl hover:bg-slate-50 transition">
                No, thank you
            </button>
        </div>
    </div>
</div>
