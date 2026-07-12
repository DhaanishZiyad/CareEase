@props(['title', 'backUrl' => url()->previous()])

<div class="pt-12 pb-6 w-full flex items-center justify-center relative px-6 md:px-10 lg:px-16">
    <div class="absolute left-6 md:left-10 lg:left-16">
        <a href="{{ $backUrl }}" class="text-slate-800 hover:text-[#3063E6] transition cursor-pointer flex items-center justify-center w-10 h-10 rounded-full hover:bg-slate-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
    </div>
    <h1 class="text-slate-900 text-2xl font-bold">{{ $title }}</h1>
</div>
