<form action="{{ route('admin.users.toggle_protection', $user->id) }}" method="POST" class="m-0"
      onsubmit="return confirm(@js($user->is_protected ? 'Lepas tanda Dilindungi pada akun '.$user->name.'? Akun ini akan bisa dihapus dan diubah perannya lagi.' : 'Tandai akun '.$user->name.' sebagai Dilindungi?'))">
    @csrf
    <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
    <button type="submit"
            title="{{ $user->is_protected ? 'Lepas tanda Dilindungi' : 'Lindungi akun penting ini dari hapus dan ubah peran' }}"
            class="inline-flex items-center justify-center px-3 text-xs font-medium border transition-all duration-150 cursor-pointer whitespace-nowrap {{ ($fullWidth ?? false) ? 'w-full min-h-[44px] py-2 rounded-xl' : 'py-1.5 rounded-lg' }} {{ $user->is_protected ? 'bg-emerald-600 border-emerald-600 text-white hover:bg-emerald-700' : 'bg-white border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
        {{ $user->is_protected ? 'Dilindungi' : 'Lindungi' }}
    </button>
</form>
