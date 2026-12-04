<div x-show="n > 0" x-cloak
     class="sticky bottom-0 z-20 -mx-4 sm:mx-0 px-4 py-3 bg-white border-t sm:border sm:rounded-2xl border-slate-200 shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
    <p class="text-sm font-bold text-slate-800"><span x-text="n"></span> perubahan belum disimpan</p>
    <div class="flex gap-2">
        <button type="button" @click="cancel()" class="flex-1 sm:flex-none min-h-[44px] px-5 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Batal</button>
        <button type="submit" class="flex-1 sm:flex-none min-h-[44px] px-5 rounded-xl bg-blue-600 text-sm font-bold text-white hover:bg-blue-700">Tinjau dan simpan</button>
    </div>
</div>
