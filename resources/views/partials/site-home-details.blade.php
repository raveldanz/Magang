<div class="grid w-full grid-cols-1 gap-4 md:grid-cols-2">
    @if($home['steps'] !== [])
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5" aria-labelledby="alur-magang">
            <h2 id="alur-magang" class="text-base font-bold text-slate-900">Alur magang</h2>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm text-slate-700 break-words">
                @foreach($home['steps'] as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </section>
    @endif

    @if($home['requirements'] !== [])
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5" aria-labelledby="persyaratan-magang">
            <h2 id="persyaratan-magang" class="text-base font-bold text-slate-900">Persyaratan magang</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-700 break-words">
                @foreach($home['requirements'] as $requirement)
                    <li>{{ $requirement }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if($home['questions'] !== [])
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5" aria-labelledby="pertanyaan-umum">
            <h2 id="pertanyaan-umum" class="text-base font-bold text-slate-900">Pertanyaan umum</h2>
            <div class="mt-2 divide-y divide-slate-100">
                @foreach($home['questions'] as [$question, $answer])
                    <details class="break-words text-sm text-slate-700">
                        <summary class="min-h-[44px] cursor-pointer py-3 font-semibold text-slate-900 focus-visible:rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">{{ $question }}</summary>
                        <p class="pb-3">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif

    @if(filled($home['contact']))
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5" aria-labelledby="petunjuk-kontak">
            <h2 id="petunjuk-kontak" class="text-base font-bold text-slate-900">Petunjuk kontak</h2>
            <p class="mt-3 whitespace-pre-line break-words text-sm text-slate-700">{{ $home['contact'] }}</p>
        </section>
    @endif
</div>
