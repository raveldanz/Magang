@extends('admin.system-settings.layout')

@section('content')
    <div>
        <h3 class="text-lg font-black text-slate-900">{{ $category['label'] }}</h3>
        <p class="text-xs text-slate-500">{{ $category['group'] }}</p>
    </div>

    @if ($category['empty'])
        @include('admin.system-settings.partials.empty')
    @else
        <div x-data="{
                  n: 0,
                  tab: @js($category['active']),
                  val(el) { return el.type === 'checkbox' ? (el.checked ? '1' : '0') : el.value; },
                  count() { this.n = [...this.$root.querySelectorAll('[data-setting]')].filter(e => this.val(e) !== e.dataset.initial).length; },
                  setDefault(el) {
                      if (!el) return;
                      if (el.type === 'checkbox') { el.checked = el.dataset.default === '1'; } else { el.value = el.dataset.default; }
                      this.count();
                  },
                  cancel() { this.$root.querySelector('form[data-settings-form]').reset(); this.$nextTick(() => this.count()); }
              }"
              x-init="count(); const h = location.hash.replace('#', ''); if (h && [...$root.querySelectorAll('[data-tab]')].some(t => t.dataset.tab === h)) tab = h; $nextTick(() => $root.querySelector('[role=tab][aria-selected=true]')?.scrollIntoView({inline: 'center', block: 'nearest'}));"
              @input="count()" @change="count()" class="space-y-4">
        <form method="POST" action="{{ route('admin.system_settings.review') }}" data-settings-form>
            @csrf
            <input type="hidden" name="kategori" value="{{ $category['slug'] }}">
            <input type="hidden" name="bagian" :value="tab">

            @if (count($category['tabs']) > 1)
                <div class="flex gap-1 overflow-x-auto pb-2" role="tablist">
                    @foreach ($category['tabs'] as $tab)
                        <button type="button" role="tab" @click="tab = @js($tab['slug'])"
                                :aria-selected="tab === @js($tab['slug']) ? 'true' : 'false'"
                                :class="tab === @js($tab['slug']) ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-200'"
                                class="shrink-0 min-h-[44px] px-4 rounded-xl text-sm font-bold">
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="bg-white border border-slate-200 rounded-2xl px-4 sm:px-6">
                @foreach ($category['tabs'] as $tab)
                    <section data-tab="{{ $tab['slug'] }}" id="{{ $tab['slug'] }}" x-show="tab === @js($tab['slug'])" @if (! $loop->first && $category['active'] !== $tab['slug']) x-cloak @endif>
                        @forelse ($tab['items'] as $item)
                            @include('admin.system-settings.partials.field', ['item' => $item])
                        @empty
                            @unless ($category['slug'] === 'dokumen' && in_array($tab['slug'], ['pejabat', 'logo-kop'], true))
                                <div class="py-6 text-sm text-slate-500">Belum ada butir pengaturan pada bagian ini.</div>
                            @endunless
                        @endforelse
                    </section>
                @endforeach
            </div>

            <div class="mt-4">
                @include('admin.system-settings.partials.savebar')
            </div>
        </form>

        @if ($category['slug'] === 'dokumen')
            <div id="pejabat-daftar" x-show="tab === 'pejabat'" @if ($category['active'] !== 'pejabat') x-cloak @endif>
                @include('admin.system-settings.partials.signatories', ['signatories' => $signatories ?? []])
            </div>
            <div id="nomor-tema-tautan" x-show="tab === 'nomor-tema'" @if ($category['active'] !== 'nomor-tema') x-cloak @endif>
                <a href="{{ route('admin.certificates.index') }}" class="block bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 min-h-[44px] hover:border-blue-300">
                    <p class="text-sm font-black text-slate-900">Tema Sertifikat</p>
                    <p class="text-xs text-slate-500 mt-1">Format nomor sertifikat, warna, dan kota diatur di halaman Tema Sertifikat.</p>
                    <span class="inline-block mt-2 text-sm font-bold text-blue-600">Buka Tema Sertifikat</span>
                </a>
            </div>
            <div id="logo-kop-daftar" x-show="tab === 'logo-kop'" @if ($category['active'] !== 'logo-kop') x-cloak @endif>
                @include('admin.system-settings.partials.logos', ['logos' => $logos ?? []])
            </div>
        @endif
        </div>
    @endif
@endsection
