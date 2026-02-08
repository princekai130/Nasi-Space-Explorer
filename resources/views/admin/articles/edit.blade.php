<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3 text-center md:text-left">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Modifikasi_Entri_Data</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Edit <span class="text-[var(--text-main)]">Kronikel</span>
                    </h1>
                </div>
                <div class="hidden md:block">
                    <span class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest border border-[var(--border-color)] px-4 py-2 rounded-full backdrop-blur-sm">
                        ID_Log: CR-{{ str_pad($article->id, 3, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-[30vw] h-full bg-blue-500/[0.03] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-5xl mx-auto px-6 py-20 relative z-10">
            <form action="/admin/articles/{{ $article->id }}" method="POST" class="space-y-12">
                @csrf
                @method('PUT')

                <div class="group space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">01.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Judul</label>
                    </div>
                    <input type="text" name="title" value="{{ $article->title }}" required
                           placeholder="Masukkan judul kronikel..."
                           class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl px-8 py-5 text-xl font-bold italic tracking-tight focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all outline-none">
                </div>

                <div class="group space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">02.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Narasi</label>
                    </div>
                    <textarea name="content" rows="12" required
                              placeholder="Tuliskan deskripsi teknis dan narasi di sini..."
                              class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2rem] px-8 py-8 text-base leading-[1.8] font-light italic focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all outline-none resize-none shadow-inner">{{ $article->content }}</textarea>
                </div>

                <div class="group space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">03.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Link Gambar</label>
                    </div>
                    <div class="relative">
                        <input type="text" name="image" value="{{ $article->image }}" required
                               placeholder="https://source-url-image.com/..."
                               class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl px-8 py-5 text-xs font-mono tracking-wider focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all outline-none">
                        <div class="absolute right-6 top-1/2 -translate-y-1/2 opacity-20 text-cyan-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="pt-12 flex flex-col md:flex-row items-center justify-between gap-8 border-t border-[var(--border-color)]">
                    <a href="/admin/articles" class="text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all flex items-center gap-3 group">
                        <span class="group-hover:-translate-x-2 transition-transform">←</span> Kembali
                    </a>
                    
                    <button type="submit" class="w-full md:w-auto px-16 py-6 bg-[var(--text-main)] text-[var(--bg-primary)] font-black uppercase tracking-[0.5em] text-[10px] rounded-full hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95 group">
                        <span class="flex items-center gap-3">
                            Simpan Perubahan
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .italic-adaptive {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
            opacity: 0.8;
        }
        .dark .italic-adaptive {
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.2);
        }
    </style>
</x-app-layout>