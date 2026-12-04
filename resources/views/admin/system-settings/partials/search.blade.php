<div class="relative" x-data="{
        q: '',
        items: @js($nav['search']),
        get results() {
            const t = this.q.trim().toLowerCase();
            if (t.length < 2) return [];
            return this.items.filter(i => (i.label + ' ' + i.help + ' ' + i.keywords.join(' ')).toLowerCase().includes(t)).slice(0, 8);
        }
    }" @click.outside="q = ''">
    <label for="cari-pengaturan" class="sr-only">Cari pengaturan</label>
    <input id="cari-pengaturan" type="search" x-model="q" placeholder="Cari pengaturan"
           class="w-full min-h-[44px] rounded-xl border-slate-300 text-sm" autocomplete="off">
    <div x-show="results.length > 0" x-cloak class="absolute z-30 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden">
        <template x-for="r in results" :key="r.key">
            <a :href="r.url" class="block min-h-[44px] px-4 py-2 hover:bg-blue-50">
                <span class="block text-sm font-bold text-slate-800" x-text="r.label"></span>
                <span class="block text-xs text-slate-500" x-text="r.help"></span>
            </a>
        </template>
    </div>
    <p x-show="q.trim().length >= 2 && results.length === 0" x-cloak class="mt-1 text-xs text-slate-500">Tidak ada pengaturan yang cocok.</p>
</div>
