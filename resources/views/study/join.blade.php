<x-guest-layout>
    <div class="w-full max-w-md mt-8 sm:mt-14 pb-10 flex flex-col gap-8">

        <div class="text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Welcome to CareEase</h1>
            <p class="text-slate-600 font-bold text-xl mt-3">Session {{ $participant }}</p>
        </div>

        <div class="bg-white border-2 border-slate-200 rounded-3xl p-6 flex flex-col gap-4 text-lg text-slate-800 leading-relaxed shadow-sm">
            <p>
                CareEase is a prototype health app made for a university research project by
                Ismail Dhaanish Ziyad.
            </p>
            <p>
                You will be asked to try a few everyday tasks, such as taking a medicine reminder
                or booking a doctor's visit.
            </p>
            <ul class="list-disc pl-6 flex flex-col gap-2">
                <li>It is the app being tested, <strong>not you</strong>.</li>
                <li>Everything you see is made up. Please do not enter any real personal details.</li>
                <li>The app records your taps and timings. It does not record your name.</li>
                <li>You can stop at any time, without giving a reason.</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('study.join.start', ['code' => $code]) }}">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <button type="submit"
                    class="w-full h-16 rounded-2xl bg-[#3063E6] hover:bg-blue-700 text-white font-bold text-xl shadow-lg shadow-blue-200 transition">
                I understand, start
            </button>
        </form>
    </div>

    <script>
        // Start every session from the default text size.
        try {
            sessionStorage.removeItem('ce_large_text');
            sessionStorage.removeItem('ce_prompt_dismissed');
        } catch (e) {}
    </script>
</x-guest-layout>
