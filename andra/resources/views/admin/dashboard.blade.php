<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-medium text-slate-200 mb-4">Filter Aspirasi</h3>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300">Tanggal</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="mt-1 block w-full rounded-lg bg-slate-800/50 border-slate-600 text-white focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300">Bulan</label>
                    <input type="month" name="month" value="{{ request('month') }}" class="mt-1 block w-full rounded-lg bg-slate-800/50 border-slate-600 text-white focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300">Nama Siswa</label>
                    <input type="text" name="siswa" value="{{ request('siswa') }}" placeholder="Cari..." class="mt-1 block w-full rounded-lg bg-slate-800/50 border-slate-600 text-white focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300">Kategori</label>
                    <select name="category" class="mt-1 block w-full rounded-lg bg-slate-800/50 border-slate-600 text-white focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4 flex justify-end space-x-2">
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition-colors">Reset</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg transition-colors">Terapkan Filter</button>
                </div>
            </form>
        </div>

        <!-- Data Table -->
        <div class="glass-panel overflow-hidden rounded-2xl">
            <div class="p-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="text-lg font-medium text-slate-200">Daftar Aspirasi</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-white/5 uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Siswa</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Judul</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-slate-300">
                        @forelse($aspirations as $aspiration)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4">{{ $aspiration->user->name }}</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-slate-700 rounded text-xs">{{ $aspiration->category->name }}</span></td>
                            <td class="px-6 py-4 truncate max-w-xs">{{ $aspiration->title }}</td>
                            <td class="px-6 py-4">
                                @if($aspiration->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded text-xs font-semibold tracking-wide">Pending</span>
                                @elseif($aspiration->status === 'processing')
                                    <span class="px-2 py-1 bg-blue-500/20 text-blue-300 rounded text-xs font-semibold tracking-wide">Diproses</span>
                                @else
                                    <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded text-xs font-semibold tracking-wide">Selesai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ $aspiration->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.aspirations.show', $aspiration) }}" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium">Lihat Detail →</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada aspirasi ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-white/5">
                {{ $aspirations->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
