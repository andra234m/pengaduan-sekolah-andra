<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Detail Aspirasi') }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="glass-panel p-6 sm:p-8 rounded-2xl">
            <div class="flex justify-between items-start mb-6 pb-6 border-b border-white/5">
                <div>
                    <h3 class="text-2xl font-bold text-white mb-2">{{ $aspiration->title }}</h3>
                    <div class="flex items-center space-x-4 text-sm text-slate-400">
                        <span>Oleh: <span class="text-indigo-300 font-medium">{{ $aspiration->user->name }}</span></span>
                        <span>•</span>
                        <span>{{ $aspiration->created_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
                <div>
                    <span class="px-3 py-1 bg-slate-700/50 border border-slate-600 rounded-full text-xs font-medium text-slate-300">{{ $aspiration->category->name }}</span>
                </div>
            </div>

            <div class="prose prose-invert max-w-none text-slate-300 mb-8">
                <p class="whitespace-pre-wrap">{{ $aspiration->description }}</p>
            </div>

            <form method="POST" action="{{ route('admin.aspirations.update', $aspiration) }}" class="bg-black/20 p-6 rounded-xl border border-white/5">
                @csrf
                @method('PUT')
                <h4 class="font-medium text-slate-200 mb-4">Tindak Lanjut & Umpan Balik</h4>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-400 mb-1">Status Progres</label>
                    <select name="status" class="block w-full border-slate-600 bg-slate-800 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="pending" {{ $aspiration->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $aspiration->status === 'processing' ? 'selected' : '' }}>Diproses (Processing)</option>
                        <option value="completed" {{ $aspiration->status === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-400 mb-1">Berikan Umpan Balik (Feedback)</label>
                    <textarea name="feedback" rows="4" class="block w-full border-slate-600 bg-slate-800 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Tuliskan umpan balik atau tindak lanjut yang telah dilakukan...">{{ old('feedback', $aspiration->feedback) }}</textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition-colors">Kembali</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg transition-colors font-medium">Update Status & Feedback</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
