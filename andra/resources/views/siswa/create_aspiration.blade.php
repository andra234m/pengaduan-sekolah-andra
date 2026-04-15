<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Kirim Aspirasi / Pengaduan') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6">
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
            <!-- Decorative gradient orb -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/30 rounded-full blur-3xl pointer-events-none"></div>

            <h3 class="text-2xl font-bold text-white mb-2 relative z-10">Sampaikan Suara Kamu</h3>
            <p class="text-slate-400 mb-8 relative z-10">Pilih kategori yang sesuai dan tuliskan detail aspirasi atau keluhanmu dengan jelas agar admin dapat menindaklanjutinya.</p>

            <form method="POST" action="{{ route('siswa.aspirations.store') }}" class="space-y-6 relative z-10">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Kategori Laporan</label>
                    <div class="relative">
                        <select name="category_id" required class="block w-full pl-4 pr-10 py-3 text-base bg-black/30 border-white/10 text-white rounded-xl focus:ring-indigo-500 focus:border-indigo-500 appearance-none shadow-inner">
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" class="bg-slate-800">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    @error('category_id') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Judul Laporan</label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="Contoh: Lampu di kelas 12A mati" class="block w-full px-4 py-3 bg-black/30 border-white/10 text-white rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-inner placeholder-slate-500">
                    @error('title') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Detail Laporan</label>
                    <textarea name="description" required rows="6" placeholder="Jelaskan secara rinci..." class="block w-full px-4 py-3 bg-black/30 border-white/10 text-white rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-inner placeholder-slate-500">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <a href="{{ route('siswa.dashboard') }}" class="px-6 py-3 bg-transparent text-slate-300 hover:text-white hover:bg-white/5 rounded-xl transition-all mr-4 font-medium">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:scale-105 active:scale-95 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
