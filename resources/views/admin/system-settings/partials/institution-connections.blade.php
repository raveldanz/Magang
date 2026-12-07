<section class="mt-4 space-y-3" aria-label="Koneksi sumber data">
    <h4 class="text-sm font-bold text-slate-900">Koneksi sumber data</h4>
    @foreach (['school' => 'Sekolah', 'college' => 'Kampus'] as $source => $label)
        @php($lastRun = $lastSyncRuns[$source] ?? null)
        <form method="POST" action="{{ route('admin.system_settings.institutions.probe', $source) }}"
            x-data="{
                busy: false,
                status: @js(session('institution_probe.source') === $source ? session('institution_probe.status') : ''),
                async check() {
                    if (this.busy) return;
                    this.busy = true;
                    this.status = '';
                    try {
                        const response = await fetch(this.$el.action, { method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(this.$el) });
                        this.status = response.ok ? (await response.json()).status : 'error';
                    } catch {
                        this.status = 'error';
                    } finally {
                        this.busy = false;
                    }
                }
            }"
            @submit.prevent="check()" class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            @csrf
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h5 class="text-sm font-bold text-slate-900">Direktori {{ $label }}</h5>
                    <p class="text-xs text-slate-600">Sinkron terakhir:
                        @if ($lastRun)
                            {{ $lastRun->finished_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                            ({{ $lastRun->status === 'success' ? 'berhasil' : 'gagal' }})
                        @else
                            belum tercatat di riwayat.
                        @endif
                    </p>
                    @if ($lastFullSync[$source])
                        <p class="text-xs text-slate-600">Sinkron penuh terakhir: {{ $lastFullSync[$source]->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
                    @endif
                </div>
                <button type="submit" :disabled="busy" class="min-h-[44px] rounded-xl border border-slate-300 px-4 text-sm font-bold text-blue-700 disabled:opacity-50"
                    aria-label="Uji koneksi direktori {{ strtolower($label) }}" x-text="busy ? 'Menguji…' : 'Uji koneksi'">Uji koneksi</button>
            </div>
            <p role="status" aria-live="polite" class="text-sm text-slate-700" :class="status && 'mt-2'"
                x-text="({connected: 'Sumber terhubung.', failed: 'Sumber tidak dapat diakses atau responsnya tidak sesuai.', disabled: 'Sumber dinonaktifkan atau alamat sumber belum diatur.', error: 'Uji koneksi belum berhasil. Coba lagi.'})[status] || ''"></p>
        </form>
    @endforeach
</section>
