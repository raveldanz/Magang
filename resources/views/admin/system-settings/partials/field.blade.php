@php
    $key = $item['key'];
    $isBool = $item['type'] === 'bool';
    $asText = fn ($v) => $isBool ? ($v ? '1' : '0') : (string) $v;
    $initial = $asText($item['value']);
    $default = $asText($item['default']);
    $inputClass = 'w-full min-h-[44px] rounded-xl border-slate-300 text-sm';
    $id = 'f-'.str_replace('.', '-', $key);
@endphp
<div data-item class="py-4 border-b border-slate-100 last:border-0">
    <div class="flex flex-wrap items-center gap-2">
        <label for="{{ $id }}" class="text-sm font-bold text-slate-900">{{ $item['label'] }}</label>
        @if ($item['is_default'])
            <span class="text-[11px] font-bold text-slate-600 bg-slate-100 rounded-full px-2 py-0.5">Bawaan</span>
        @else
            <span class="text-[11px] font-bold text-amber-700 bg-amber-50 rounded-full px-2 py-0.5">Diubah</span>
        @endif
        @if ($item['risky'])
            <span class="text-[11px] font-bold text-rose-700 bg-rose-50 rounded-full px-2 py-0.5">Berdampak luas</span>
        @endif
    </div>
    <p class="mt-1 text-xs text-slate-500">{{ $item['help'] }}</p>

    <div class="mt-2 sm:flex sm:items-center sm:gap-3">
        <div class="sm:flex-1">
            <input type="hidden" name="expected[{{ $key }}]" value="{{ $initial }}">

            @if ($isBool)
                <input type="hidden" name="settings[{{ $key }}]" value="0">
                <label class="inline-flex items-center gap-3 min-h-[44px] cursor-pointer">
                    <input id="{{ $id }}" type="checkbox" name="settings[{{ $key }}]" value="1" @checked($item['value'])
                           data-setting data-initial="{{ $initial }}" data-default="{{ $default }}"
                           class="w-6 h-6 rounded border-slate-300 text-blue-600">
                    <span class="text-sm text-slate-700">Ya, nyalakan</span>
                </label>
            @elseif ($item['type'] === 'select')
                <select id="{{ $id }}" name="settings[{{ $key }}]" data-setting data-initial="{{ $initial }}" data-default="{{ $default }}" class="{{ $inputClass }}">
                    @foreach ($item['options'] as $value => $label)
                        <option value="{{ $value }}" @selected((string) $value === $initial)>{{ $label }}</option>
                    @endforeach
                </select>
            @elseif (in_array($item['type'], ['textarea', 'template'], true))
                <div x-data="{
                        insert(placeholder) {
                            const el = document.getElementById('{{ $id }}');
                            const start = el.selectionStart ?? el.value.length;
                            const end = el.selectionEnd ?? el.value.length;
                            el.value = el.value.slice(0, start) + placeholder + el.value.slice(end);
                            el.focus();
                            el.selectionStart = el.selectionEnd = start + placeholder.length;
                            el.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                     }">
                    <textarea id="{{ $id }}" name="settings[{{ $key }}]" rows="5" data-setting data-initial="{{ $initial }}" data-default="{{ $default }}" class="{{ $inputClass }}">
{{ $initial }}</textarea>
                    @if (! empty($item['placeholders']))
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($item['placeholders'] as $placeholder)
                                <button type="button" @click="insert('{{ '{'.$placeholder.'}' }}')"
                                        class="min-h-[44px] px-3 rounded-lg border border-slate-300 bg-slate-50 text-xs font-bold text-slate-700 hover:bg-slate-100">
                                    {{ '{'.$placeholder.'}' }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                    @if ($item['type'] === 'template')
                        <p class="mt-1 text-xs text-slate-500">Ketuk isian di atas untuk menyisipkannya. Tulis **teks** untuk membuat teks tebal.</p>
                    @endif
                </div>
            @elseif ($item['type'] === 'int')
                <input id="{{ $id }}" type="number" inputmode="numeric" name="settings[{{ $key }}]" value="{{ $initial }}" data-setting data-initial="{{ $initial }}" data-default="{{ $default }}" class="{{ $inputClass }}">
            @else
                <input id="{{ $id }}" type="{{ $item['type'] === 'date' ? 'date' : 'text' }}" name="settings[{{ $key }}]" value="{{ $initial }}" data-setting data-initial="{{ $initial }}" data-default="{{ $default }}" class="{{ $inputClass }}">
            @endif
        </div>

        <button type="button" @click="setDefault($el.closest('[data-item]').querySelector('[data-setting]'))"
                class="mt-2 sm:mt-0 min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 whitespace-nowrap">
            Kembalikan ke bawaan
        </button>
    </div>

    @if ($item['used_in'] !== '')
        <p class="mt-1 text-[11px] text-slate-400">Dipakai di: {{ $item['used_in'] }}</p>
    @endif
</div>
