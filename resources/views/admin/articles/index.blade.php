<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3 text-center md:text-left">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Log_Intelijen_Pusat</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Arsip <span class="text-[var(--text-main)]">Kronikel</span>
                    </h1>
                </div>
                
                <a href="/admin/articles/create" class="group flex items-center gap-4 px-10 py-5 bg-[var(--text-main)] text-[var(--bg-primary)] font-black uppercase tracking-[0.4em] text-[10px] rounded-2xl hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                    Inisiasi_Log_Baru
                </a>
            </div>
            <div class="absolute top-0 left-0 w-[40vw] h-full bg-blue-500/[0.03] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16 relative z-10">
            @if($articles->count() == 0)
                <div class="flex flex-col items-center justify-center py-48 border-2 border-dashed border-[var(--border-color)] rounded-[3.5rem] bg-[var(--bg-secondary)] opacity-50">
                    <p class="text-[var(--text-muted)] italic tracking-[0.3em] font-light text-xs uppercase text-center leading-loose">
                        Tidak ada paket data kronikel terdeteksi di sektor ini.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $a)
                    <div class="group relative">
                        <div class="relative h-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:shadow-2xl hover:bg-[var(--bg-primary)]">
                            
                            <div class="relative h-44 overflow-hidden bg-black/20">
                                <img src="{{ $a->image }}" alt="{{ $a->title }}" class="w-full h-full object-cover grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-[2s]">
                                <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent opacity-90 transition-colors duration-500"></div>
                                
                                <div class="absolute top-5 right-5">
                                    <span class="px-3 py-1 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-full text-[9px] font-mono text-cyan-500 font-bold uppercase tracking-widest backdrop-blur-md">
                                        {{ $a->created_at->format('d.m.y') }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-8 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xl font-black text-[var(--text-main)] mb-4 italic tracking-tight uppercase group-hover:text-cyan-500 transition-colors leading-tight line-clamp-2">
                                        {{ $a->title }}
                                    </h3>
                                    
                                    <div class="flex items-center gap-3 mb-8">
                                        <span class="flex items-center gap-2 text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse shadow-[0_0_5px_rgba(16,185,129,0.5)]"></span> 
                                            Status_Akses: Publik
                                        </span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 pt-6 border-t border-[var(--border-color)]">
                                    <a href="/admin/articles/{{ $a->id }}/edit" class="flex items-center justify-center gap-2 py-3 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-xl text-[9px] font-black uppercase tracking-[0.3em] text-[var(--text-muted)] hover:text-[var(--text-main)] hover:bg-cyan-500 hover:text-black hover:border-cyan-500 transition-all active:scale-95 group/btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit_Log
                                    </a>

                                    <form action="/admin/articles/{{ $a->id }}" method="POST" class="w-full" onsubmit="return confirm('Eksekusi pembersihan log permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full flex items-center justify-center py-3 bg-red-500/5 border border-red-500/10 text-red-500 rounded-xl text-[9px] font-black uppercase tracking-[0.3em] hover:bg-red-500 hover:text-white transition-all active:scale-95">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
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
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
    </style>
</x-app-layout>