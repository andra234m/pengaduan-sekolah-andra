<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Kelola Kategori') }}
        </h2>
    </x-slot>

    <div class="space-y-6 max-w-4xl mx-auto">
        <!-- Add Category Form -->
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-medium text-slate-200 mb-4">Tambah Kategori Baru</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-4">
                @csrf
                <div class="flex-grow">
                    <input type="text" name="name" required placeholder="Nama Kategori" class="block w-full rounded-lg bg-slate-800/50 border-slate-600 text-white focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg transition-colors font-medium">Tambah</button>
            </form>
        </div>

        <!-- Categories List -->
        <div class="glass-panel overflow-hidden rounded-2xl">
            <div class="p-6 border-b border-white/5">
                <h3 class="text-lg font-medium text-slate-200">Daftar Kategori</h3>
            </div>
            <div class="p-6">
                <ul class="divide-y divide-white/5 space-y-3">
                    @foreach($categories as $category)
                    <li class="pt-3 first:pt-0 flex justify-between items-center bg-white/5 p-4 rounded-xl border border-white/5">
                        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex-grow flex items-center pr-4">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $category->name }}" required class="bg-transparent border-0 border-b border-slate-600 text-white focus:ring-0 focus:border-indigo-500 flex-grow py-1 px-2">
                            <button type="submit" class="ml-4 text-xs bg-slate-700 hover:bg-slate-600 text-white px-3 py-1.5 rounded transition">Simpan Ubahan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 px-3 py-1.5 rounded transition text-xs font-medium">Hapus</button>
                        </form>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
