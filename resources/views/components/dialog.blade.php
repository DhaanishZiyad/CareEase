<!-- Reusable Dialog Component -->
<!-- Listens for 'dialog' events on the window to trigger -->
<div x-data="{
        open: false,
        title: '',
        message: '',
        type: 'confirm', // 'confirm', 'warning', 'info'
        confirmText: 'Confirm',
        cancelText: 'Cancel',
        onConfirm: null,
        onCancel: null,
        
        showDialog(detail) {
            this.title = detail.title || 'Are you sure?';
            this.message = detail.message || '';
            this.type = detail.type || 'confirm';
            this.confirmText = detail.confirmText || 'Confirm';
            this.cancelText = detail.cancelText || 'Cancel';
            this.onConfirm = detail.onConfirm || null;
            this.onCancel = detail.onCancel || null;
            this.open = true;
            document.body.classList.add('overflow-hidden');
        },
        
        closeDialog() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            if (this.onCancel) this.onCancel();
        },
        
        confirmAction() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            if (this.onConfirm) this.onConfirm();
        }
    }"
    @dialog.window="showDialog($event.detail)"
    @keydown.escape.window="if(open) closeDialog()"
    style="display: none;"
    x-show="open"
    class="relative z-[100]" 
    aria-labelledby="dialog-title" 
    role="dialog" 
    aria-modal="true"
>
    <!-- Background overlay -->
    <div x-show="open"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
         @click="closeDialog()"></div>

    <!-- Modal panel -->
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="open"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                 @click.stop
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-lg sm:max-w-xl border border-slate-100">
                
                <div class="bg-white px-6 py-8 sm:p-10">
                    <div class="sm:flex sm:items-start">
                        <!-- Dynamic Icon based on type -->
                        <div class="mx-auto flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-14 sm:w-14"
                             :class="{
                                 'bg-blue-100 text-blue-600': type === 'info',
                                 'bg-amber-100 text-amber-600': type === 'warning',
                                 'bg-[#E6EDFA] text-[#3063E6]': type === 'confirm'
                             }">
                            
                            <!-- Info Icon -->
                            <svg x-show="type === 'info'" class="h-8 w-8 sm:h-7 sm:w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            
                            <!-- Warning Icon -->
                            <svg x-show="type === 'warning'" class="h-8 w-8 sm:h-7 sm:w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3Z" />
                            </svg>

                            <!-- Confirm (Question) Icon -->
                            <svg x-show="type === 'confirm'" class="h-8 w-8 sm:h-7 sm:w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                            </svg>
                        </div>
                        
                        <div class="mt-5 text-center sm:ml-6 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-2xl font-bold leading-6 text-slate-900" id="dialog-title" x-text="title"></h3>
                            <div class="mt-4">
                                <p class="text-lg text-slate-600 whitespace-pre-line leading-relaxed" x-html="message"></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-50 px-6 py-6 sm:flex sm:flex-row-reverse sm:px-10 gap-4 flex flex-col">
                    <button type="button" 
                            @click="confirmAction()"
                            class="inline-flex w-full justify-center items-center rounded-2xl px-6 py-4 text-lg font-bold text-white shadow-sm focus:outline-none focus:ring-4 focus:ring-offset-2 sm:ml-3 sm:w-auto transition-all"
                            :class="{
                                'bg-[#3063E6] hover:bg-blue-700 focus:ring-blue-500': type === 'confirm' || type === 'info',
                                'bg-[#DE0A0A] hover:bg-red-700 focus:ring-red-500': type === 'warning'
                            }"
                            x-text="confirmText">
                    </button>
                    <button type="button" 
                            @click="closeDialog()"
                            class="mt-3 inline-flex w-full justify-center items-center rounded-2xl bg-white px-6 py-4 text-lg font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200 sm:mt-0 sm:w-auto transition-all"
                            x-text="cancelText">
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
