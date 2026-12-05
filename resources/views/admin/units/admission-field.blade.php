<div>
    <x-input-label for="accepting_applications" value="Penerimaan pengajuan baru" />
    <select id="accepting_applications" name="accepting_applications"
        class="mt-1 block min-h-[44px] w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
        <option value="1" @selected(old('accepting_applications', $accepting))>Dibuka</option>
        <option value="0" @selected(! old('accepting_applications', $accepting))>Ditutup</option>
    </select>
    @error('accepting_applications')
        <span class="mt-1 block text-xs font-medium text-rose-600">{{ $message }}</span>
    @enderror
</div>
