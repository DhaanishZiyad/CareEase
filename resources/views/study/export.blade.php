<x-guest-layout>
    <div class="w-full max-w-md mt-8 pb-10 flex flex-col gap-6">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Study data export</h1>

        <pre class="bg-white border-2 border-slate-200 rounded-2xl p-4 text-sm text-slate-800 whitespace-pre-wrap">{{ $output }}</pre>

        <div class="flex flex-col gap-3">
            @foreach($files as $file)
                <a href="{{ route('study.export.file', ['file' => $file, 'key' => $key]) }}"
                   class="w-full h-14 rounded-2xl bg-[#3063E6] hover:bg-blue-700 text-white font-bold text-lg flex items-center justify-center transition">
                    Download {{ $file }}.csv
                </a>
            @endforeach
        </div>

        <p class="text-slate-600 text-base">Each download is a fresh snapshot of the database.</p>
    </div>
</x-guest-layout>
