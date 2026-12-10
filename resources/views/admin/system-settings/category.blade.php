@extends('admin.system-settings.layout')

@section('content')
    @php($portalAssetSections = $category['slug'] === 'identitas' ? ['media', 'panduan', 'pengumuman'] : [])
    <div>
        <h3 class="text-lg font-black text-slate-900">{{ $category['label'] }}</h3>
        <p class="text-xs text-slate-500">{{ $category['group'] }}</p>
    </div>

    @if ($category['empty'])
        @include('admin.system-settings.partials.empty')
    @else
        <div x-data="{
                  n: 0,
                  pv: 'sertifikat',
                  preview(blank) {
                      const f = this.$root.querySelector('form[data-settings-form]');
                      const old = { action: f.action, target: f.target };
                      f.action = this.$root.dataset['preview' + (this.pv === 'surat' ? 'Surat' : 'Sertifikat')];
                      f.target = blank ? '_blank' : 'pratinjau';
                      f.submit();
                      f.action = old.action;
                      f.target = old.target;
                  },
                  wide() { return window.matchMedia('(min-width: 1024px)').matches; },
                  showPreview(kind) { this.pv = kind; if (this.wide()) this.preview(false); },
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
              x-init="count(); const h = location.hash.replace('#', ''); if (h && [...$root.querySelectorAll('[data-tab]')].some(t => t.dataset.tab === h)) tab = h; $nextTick(() => $root.querySelector('[role=tab][aria-selected=true]')?.scrollIntoView({inline: 'center', block: 'nearest'})); if ($root.dataset.previewSertifikat && wide()) $nextTick(() => preview(false));"
              @if ($category['slug'] === 'dokumen')
              data-preview-sertifikat="{{ route('admin.system_settings.preview', ['document' => 'sertifikat']) }}"
              data-preview-surat="{{ route('admin.system_settings.preview', ['document' => 'surat']) }}"
              @endif
              @input="count()" @change="count()" class="space-y-4">
        <div @class(['lg:grid lg:grid-cols-2 lg:gap-4 lg:items-start' => $category['slug'] === 'dokumen'])>
        <div class="min-w-0 space-y-4">
        <form method="POST" action="{{ route('admin.system_settings.review') }}" data-settings-form>
            @csrf
            <input type="hidden" name="kategori" value="{{ $category['slug'] }}">
            <input type="hidden" name="bagian" :value="tab">

            @if (count($category['tabs']) > 1)
                <div class="flex gap-1 overflow-x-auto pb-2 sm:flex-wrap sm:overflow-visible" role="tablist">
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

            <div class="bg-white border border-slate-200 rounded-2xl px-4 sm:px-6" @if ($portalAssetSections !== []) x-show="!@js($portalAssetSections).includes(tab)" @endif>
                @foreach ($category['tabs'] as $tab)
                    <section data-tab="{{ $tab['slug'] }}" id="{{ $tab['slug'] }}" x-show="tab === @js($tab['slug'])" @if (! $loop->first && $category['active'] !== $tab['slug']) x-cloak @endif>
                        @if ($category['slug'] === 'pendaftaran' && $tab['slug'] === 'bidang-durasi')
                            <a href="{{ route('admin.units.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-blue-700 underline">Kelola kuota dan penerimaan per bidang</a>
                        @endif
                        @if ($category['slug'] === 'keamanan' && $tab['slug'] === 'akun')
                            <a href="#akun-peran" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-blue-700 underline">Tambah akun per peran, lindungi akun penting, dan bersihkan data contoh</a>
                        @endif
                        @if ($category['slug'] === 'identitas' && $tab['slug'] === 'instansi')
                            <a href="{{ route('admin.agency_profile.edit') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-blue-700 underline">Buka profil instansi</a>
                        @endif
                        @forelse ($tab['items'] as $item)
                            @include('admin.system-settings.partials.field', ['item' => $item])
                        @empty
                            @unless (($category['slug'] === 'dokumen' && in_array($tab['slug'], ['pejabat', 'logo-kop'], true)) || in_array($tab['slug'], $portalAssetSections, true))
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
        {{-- Daftar pejabat, logo kop, dan tautan tema berada tepat di bawah formulirnya, bukan di bawah pratinjau. --}}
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

        @if ($category['slug'] === 'data-institusi')
            @include('admin.system-settings.partials.institution-connections')
        @endif

        @if ($category['slug'] === 'keamanan' && $securityTools)
            @include('admin.system-settings.partials.security-tools', $securityTools)
        @endif

        @if ($category['slug'] === 'dokumen')
            <aside class="mt-4 lg:mt-0 lg:sticky lg:top-4 space-y-2" aria-label="Pratinjau dokumen">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1" role="group" aria-label="Jenis dokumen">
                        <button type="button" @click="showPreview('sertifikat')" :class="pv === 'sertifikat' ? 'bg-blue-600 text-white' : 'text-slate-700'" class="min-h-[44px] px-4 rounded-lg text-sm font-bold">Sertifikat</button>
                        <button type="button" @click="showPreview('surat')" :class="pv === 'surat' ? 'bg-blue-600 text-white' : 'text-slate-700'" class="min-h-[44px] px-4 rounded-lg text-sm font-bold">Surat</button>
                    </div>
                    <button type="button" @click="preview(false)" class="hidden lg:inline-flex items-center min-h-[44px] px-5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50">Perbarui pratinjau</button>
                    <button type="button" @click="preview(true)" class="lg:hidden inline-flex items-center min-h-[44px] px-5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50">Lihat pratinjau</button>
                </div>
                <p class="text-xs text-slate-500">Pratinjau memakai isian yang belum disimpan dan tidak mengubah apa pun.</p>
                <iframe name="pratinjau" title="Pratinjau dokumen" class="hidden lg:block w-full h-[75vh] rounded-2xl border border-slate-200 bg-slate-50"></iframe>
            </aside>
        @endif
        @if ($category['slug'] === 'identitas')
            <div x-show="tab === 'media'" @if ($category['active'] !== 'media') x-cloak @endif>
                @include('admin.system-settings.partials.portal-assets', ['guides' => false])
            </div>
            <div x-show="tab === 'panduan'" @if ($category['active'] !== 'panduan') x-cloak @endif>
                @include('admin.system-settings.partials.portal-assets', ['guides' => true])
            </div>
            <div x-show="tab === 'pengumuman'" @if ($category['active'] !== 'pengumuman') x-cloak @endif>
                <a href="{{ route('admin.system_settings.announcements.index') }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-blue-700">Kelola pengumuman</a>
            </div>
        @endif
        </div>

        </div>
    @endif
@endsection
