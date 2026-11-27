<div>
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800 flex items-center gap-3">
        <a href="{{ route('more') }}" wire:navigate class="p-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white" aria-label="Kembali">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="font-bold text-slate-800 dark:text-slate-100 text-base">Kategori Transaksi</h1>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-5">
        <form wire:submit="save" class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-3">
            <div class="flex justify-between items-center">
                <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $editingId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
                @if($editingId)
                    <button type="button" wire:click="resetForm" class="text-xs font-semibold text-slate-400 cursor-pointer">Batal</button>
                @endif
            </div>

            <div class="grid grid-cols-4 gap-2">
                <div>
                    <label class="text-[11px] text-slate-400 font-medium">Ikon</label>
                    <input type="text" wire:model="icon" maxlength="16" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-center text-sm text-slate-800 dark:text-slate-100">
                </div>
                <div class="col-span-3">
                    <label class="text-[11px] text-slate-400 font-medium">Nama Kategori</label>
                    <input type="text" wire:model="name" placeholder="Contoh: Hiburan" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100">
                    @error('name') <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="text-[11px] text-slate-400 font-medium">Tipe</label>
                    <select wire:model="type" class="w-full mt-1 p-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-100">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
                <div>
                    <label class="text-[11px] text-slate-400 font-medium">Warna</label>
                    <select wire:model="color" class="w-full mt-1 p-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-100">
                        <option value="orange">Oranye</option>
                        <option value="blue">Biru</option>
                        <option value="emerald">Emerald</option>
                        <option value="violet">Ungu</option>
                        <option value="amber">Kuning</option>
                        <option value="rose">Merah</option>
                        <option value="teal">Teal</option>
                        <option value="slate">Abu</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl cursor-pointer">
                {{ $editingId ? 'Simpan Perubahan' : 'Tambah Kategori' }}
            </button>
        </form>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($this->categories as $category)
                <div class="p-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-sm shrink-0">{{ $category->icon }}</span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $category->name }}</p>
                            <p class="text-[11px] {{ $category->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} font-medium">
                                {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" wire:click="edit({{ $category->id }})" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 cursor-pointer">Edit</button>
                        <button
                            type="button"
                            wire:click="delete({{ $category->id }})"
                            wire:confirm="Hapus kategori ini?"
                            class="text-xs font-semibold text-rose-500 dark:text-rose-400 cursor-pointer"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</div>
