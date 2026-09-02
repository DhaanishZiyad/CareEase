<x-app-layout>
    @php
        $isEdit = isset($medication);
        $title  = $isEdit ? 'Edit Medication' : 'Add Medication';
        $action = $isEdit
            ? route('user.medications.update', $medication)
            : route('user.medications.store');

        $allTimes  = ['06:00 AM','07:00 AM','08:00 AM','09:00 AM','10:00 AM','11:00 AM',
                      '12:00 PM','01:00 PM','02:00 PM','03:00 PM','04:00 PM','05:00 PM',
                      '06:00 PM','07:00 PM','08:00 PM','09:00 PM','10:00 PM'];
        $allDays   = ['Sun','Mon','Tue','Wed','Thur','Fri','Sat'];
        $selTimes  = old('times', $isEdit ? $medication->times  : []);
        $selDays   = old('days',  $isEdit ? $medication->days   : ['Sun','Mon','Tue','Wed','Thur','Fri','Sat']);
    @endphp

    <x-page-header :title="$title" :backUrl="route('user.medications.manage')" />

    <div class="p-6 pb-32 sm:pb-6 md:p-10 lg:px-16 max-w-2xl mx-auto w-full">

        <form method="POST" action="{{ $action }}">
            @csrf
            @if($isEdit) @method('PATCH') @endif

            {{-- Validation errors --}}
            @if($errors->any())
                <div class="mb-6 bg-red-50 border-2 border-red-200 rounded-2xl px-5 py-4">
                    <ul class="list-disc list-inside text-red-700 font-medium text-base space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Medication Name --}}
            <div class="mb-8">
                <label for="med-name" class="block text-slate-900 font-bold text-base mb-2">Medication Name</label>
                <input id="med-name" type="text" name="name"
                       value="{{ old('name', $isEdit ? $medication->name : '') }}"
                       required placeholder="e.g. Paracetamol 500mg"
                       class="w-full h-14 px-5 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white {{ $errors->has('name') ? 'border-red-400' : '' }}">
            </div>

            {{-- Dosage --}}
            <div class="mb-8">
                <label class="block text-slate-900 font-bold text-base mb-2">Dosage</label>
                <div class="flex gap-3">
                    <select name="dosage_amount"
                            class="h-14 px-4 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white w-28 {{ $errors->has('dosage_amount') ? 'border-red-400' : '' }}">
                        @foreach(['1/4','1/2','1','1.5','2','3','4','5','10','15','20'] as $amt)
                            <option value="{{ $amt }}" {{ old('dosage_amount', $isEdit ? $medication->dosage_amount : '1') === $amt ? 'selected' : '' }}>
                                {{ $amt }}
                            </option>
                        @endforeach
                    </select>
                    <select name="dosage_type"
                            class="h-14 px-4 rounded-2xl border-2 border-slate-200 text-slate-900 text-lg focus:outline-none focus:border-[#3063E6] transition bg-white flex-grow {{ $errors->has('dosage_type') ? 'border-red-400' : '' }}">
                        @foreach(['Tablet','Capsule','Liquid (ml)','Injection','Patch','Drops','Other'] as $type)
                            <option value="{{ $type }}" {{ old('dosage_type', $isEdit ? $medication->dosage_type : 'Tablet') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Times --}}
            <div class="mb-8" x-data="{
                selected: {{ json_encode($selTimes) }},
                toggle(t) {
                    const i = this.selected.indexOf(t);
                    i === -1 ? this.selected.push(t) : this.selected.splice(i, 1);
                }
            }">
                <label class="block text-slate-900 font-bold text-base mb-3">When to take it</label>
                <p class="text-slate-500 text-sm mb-3 font-medium">Select all the times this medication is due each day.</p>

                <template x-for="t in selected" :key="t">
                    <input type="hidden" name="times[]" :value="t">
                </template>

                <div class="grid grid-cols-3 gap-2">
                    @foreach($allTimes as $t)
                        <button type="button"
                                @click="toggle('{{ $t }}')"
                                :class="selected.includes('{{ $t }}')
                                    ? 'bg-[#3063E6] border-[#3063E6] text-white shadow shadow-blue-200'
                                    : 'bg-white border-slate-200 text-slate-700 hover:border-blue-300'"
                                class="border-2 rounded-xl py-3 font-bold text-base transition-all text-center">
                            {{ $t }}
                        </button>
                    @endforeach
                </div>
                @error('times') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            {{-- Days --}}
            <div class="mb-10" x-data="{
                selected: {{ json_encode($selDays) }},
                toggle(d) {
                    const i = this.selected.indexOf(d);
                    i === -1 ? this.selected.push(d) : this.selected.splice(i, 1);
                }
            }">
                <label class="block text-slate-900 font-bold text-base mb-3">Which days</label>

                <template x-for="d in selected" :key="d">
                    <input type="hidden" name="days[]" :value="d">
                </template>

                <div class="flex flex-wrap gap-2">
                    @foreach($allDays as $day)
                        <button type="button"
                                @click="toggle('{{ $day }}')"
                                :class="selected.includes('{{ $day }}')
                                    ? 'bg-[#3063E6] border-[#3063E6] text-white shadow shadow-blue-200'
                                    : 'bg-white border-slate-200 text-slate-700 hover:border-blue-300'"
                                class="border-2 rounded-xl h-12 w-16 font-bold text-base transition-all text-center">
                            {{ $day }}
                        </button>
                    @endforeach
                </div>
                @error('days') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full h-16 rounded-2xl bg-[#3063E6] hover:bg-blue-700 text-white font-bold text-xl shadow-[0_4px_14px_0_rgba(48,99,230,0.39)] transition">
                {{ $isEdit ? 'Save Changes' : 'Add Medication' }}
            </button>
        </form>
    </div>

    <x-bottom-nav role="user" active="meds" />
</x-app-layout>
