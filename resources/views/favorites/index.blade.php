<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-white selection:text-black transition-colors duration-500 pb-32">
        
        <div class="fixed inset-0 z-0 opacity-[0.02] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="relative z-10 max-w-7xl mx-auto px-8 flex flex-col md:flex-row justify-between items-end gap-10">
                <div class="space-y-4">
                    <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Arsip_Pribadi</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive leading-none transition-all">
                        Arsip <span class="text-[var(--text-main)]">APOD</span>
                    </h1>
                </div>
                
                <div class="flex items-center gap-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] px-10 py-5 rounded-[2.5rem] shadow-sm transition-colors duration-500">
                    <div class="text-right">
                        <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-[0.4em] mb-1 font-bold">Item_Terenkripsi</p>
                        <p class="text-3xl font-black font-mono tracking-tighter text-[var(--text-main)]">{{ $favorites->count() }}</p>
                    </div>
                    <div class="h-10 w-[1px] bg-[var(--border-color)]"></div>
                    <div class="text-cyan-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-8 py-20 relative z-10">
            @if($favorites->count() == 0)
                <div class="flex flex-col items-center justify-center py-48 border-2 border-dashed border-[var(--border-color)] rounded-[3.5rem] bg-[var(--bg-secondary)] transition-all text-center">
                    <p class="text-[var(--text-muted)] italic tracking-[0.4em] font-light text-xs uppercase leading-loose">
                        Penyimpanan orbital saat ini sedang luring.<br>Tidak ada artefak terdeteksi.
                    </p>
                    <a href="/apod" class="mt-10 px-10 py-4 bg-[var(--text-main)] text-[var(--bg-primary)] text-[10px] font-black uppercase tracking-[0.4em] rounded-full hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl">
                        Inisiasi Rekognisi
                    </a>
                </div>
            @else
                <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
                    @foreach($favorites as $fav)
                    <div class="relative group break-inside-avoid">
                        <div class="relative overflow-hidden bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] transition-all duration-500 hover:bg-[var(--bg-primary)] hover:border-cyan-500/50 hover:-translate-y-2 hover:shadow-2xl">
                            
                            <div class="relative overflow-hidden">
                                <img src="{{ $fav->image_url }}" alt="{{ $fav->title }}" 
                                     class="w-full h-auto object-cover grayscale opacity-70 transition-all duration-[1.5s] group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent opacity-90 transition-colors duration-500"></div>
                            </div>

                            <div class="p-10">
                                <h3 class="text-2xl font-black text-[var(--text-main)] tracking-tighter mb-4 uppercase italic leading-tight group-hover:text-cyan-500 transition-colors">
                                    {{ $fav->title }}
                                </h3>
                                <p class="text-[var(--text-muted)] text-sm leading-relaxed font-light line-clamp-3 italic mb-10">
                                    {{ $fav->explanation }}
                                </p>

                                <div class="flex items-center justify-between border-t border-[var(--border-color)] pt-8">
                                    <span class="text-[10px] font-mono text-[var(--text-muted)] uppercase tracking-[0.3em]">Entri_Log: #{{ $fav->id }}</span>
                                    
                                    <form action="/favorites/{{ $fav->id }}" method="POST" onsubmit="return confirm('Inisiasi pembersihan data permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Bersihkan_Data" class="group/btn relative p-3 rounded-full border border-[var(--border-color)] bg-[var(--bg-primary)] text-[var(--text-muted)] hover:text-red-500 hover:border-red-500/50 hover:bg-red-500/10 transition-all duration-300 active:scale-90">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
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
        /* Tipografi Judul Adaptif */
        .italic-adaptive {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
            opacity: 0.8;
        }
        .dark .italic-adaptive {
            -webkit-text-stroke: 1px rgba(255,255,255,0.2);
        }
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1.5s ease-out forwards; }
    </style>
</x-app-layout>