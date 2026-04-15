<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Dashboard Siswa') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-slate-200">Riwayat Aspirasi Kamu</h3>
            <a href="{{ route('siswa.aspirations.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-medium rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:scale-105 active:scale-95 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Buat Laporan Baru
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($aspirations as $aspiration)
            <div class="glass-panel p-6 rounded-2xl flex flex-col h-full transform transition hover:-translate-y-1 hover:shadow-2xl border-t border-white/10 group relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-white/5 rounded-full blur-2xl group-hover:bg-indigo-500/20 transition-all"></div>
                
                <div class="flex justify-between items-start mb-4 relative z-10">
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-800 text-indigo-300 rounded-full border border-indigo-500/30">{{ $aspiration->category->name }}</span>
                    @if($aspiration->status === 'pending')
                        <span class="text-xs font-medium px-2 py-1 text-yellow-400 bg-yellow-400/10 rounded-lg">Menunggu</span>
                    @elseif($aspiration->status === 'processing')
                        <span class="text-xs font-medium px-2 py-1 text-blue-400 bg-blue-400/10 rounded-lg flex items-center"><span class="animate-pulse w-2 h-2 bg-blue-400 rounded-full mr-1.5"></span>Diproses</span>
                    @else
                        <span class="text-xs font-medium px-2 py-1 text-green-400 bg-green-400/10 rounded-lg">Selesai</span>
                    @endif
                </div>
                
                <h4 class="text-lg font-bold text-white mb-2 relative z-10">{{ $aspiration->title }}</h4>
                <p class="text-sm text-slate-400 mb-4 flex-grow line-clamp-3 relative z-10">{{ $aspiration->description }}</p>
                
                <div class="mt-4 pt-4 border-t border-white/5 relative z-10 text-sm">
                    <div class="flex items-center text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ $aspiration->created_at->format('d M Y') }}
                    </div>
                    
                    @if($aspiration->feedback)
                    <div class="bg-indigo-900/30 border border-indigo-500/30 p-3 rounded-xl mt-3">
                        <p class="text-xs text-indigo-200 font-medium mb-1">Pesan dari Admin:</p>
                        <p class="text-white text-sm">"{{ $aspiration->feedback }}"</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 text-center glass-panel rounded-2xl">
                <div class="w-20 h-20 mx-auto bg-slate-800 rounded-full flex items-center justify-center mb-4 border border-white/5">
                    <svg class="w-10 h-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-white mb-2">Belum Ada Aspirasi</h4>
                <p class="text-slate-400">Kamu belum pernah mengirimkan aspirasi atau pengaduan.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
