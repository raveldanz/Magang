@php($defaultWeights = \App\Support\EvaluationPolicy::defaultCombinedWeights())

<button type="button"
        @click="weightMentor = {{ $defaultWeights['weight_mentor'] }}; updateLecturer()"
        class="min-h-[44px] rounded-xl border border-slate-300 bg-white px-4 text-xs font-bold text-slate-700 hover:bg-slate-50">
    Gunakan bobot bawaan
</button>
