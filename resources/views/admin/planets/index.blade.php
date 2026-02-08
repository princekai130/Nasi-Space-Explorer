<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Manajemen_Sumber_Daya_Galaksi</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Registrasi <span class="text-[var(--text-main)]">Aset</span>
                    </h1>
                </div>
                
                <form method="POST" action="/admin/planets/fetch" class="relative group">
                    @csrf
                    <div class="absolute -inset-px bg-cyan-500/20 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    <button class="relative flex items-center gap-4 px-10 py-5 bg-[var(--text-main)] text-[var(--bg-primary)] font-black uppercase tracking-[0.4em] text-[10px] rounded-2xl hover:bg-cyan-500 hover:text-black transition-all duration-500 active:scale-95 shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 animate-spin-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Sinkronisasi_Data_Celestial
                    </button>
                </form>
            </div>
            <div class="absolute top-0 left-0 w-[40vw] h-full bg-cyan-500/[0.03] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-12 relative z-10">
            
            {{-- PESAN STATUS ADAPTIF --}}
            @if (session('success'))
                <div class="mb-10 flex items-center gap-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/5 p-6 text-emerald-500 transition-all animate-fade-in">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/10 text-xs">✓</span>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] italic">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-10 rounded-2xl border border-red-500/20 bg-red-500/5 p-8 text-red-500 transition-all animate-fade-in">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Kegagalan_Sinkronisasi_Kritis</span>
                    </div>
                    <p class="text-[10px] font-mono uppercase tracking-tighter opacity-80">>> {{ session('error') }}</p>
                </div>
            @endif

            <div class="space-y-4">
                <div class="flex items-center justify-between px-6 mb-8">
                    <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-40">Aset_Sektor_Aktif</h3>
                    <span class="text-[9px] font-mono opacity-30">{{ $planets->count() }} ENTITAS_TERINDEKS</span>
                </div>

                @if($planets->count() === 0)
                    <div class="py-32 border-2 border-dashed border-[var(--border-color)] rounded-[3rem] text-center bg-[var(--bg-secondary)] opacity-50">
                        <p class="text-[10px] font-mono uppercase tracking-[0.3em] italic text-[var(--text-muted)]">Menunggu sinkronisasi data planetary...</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($planets as $p)
                            <div class="group flex flex-col md:flex-row items-center justify-between p-6 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl transition-all duration-500 hover:border-cyan-500/30 hover:bg-[var(--bg-primary)] hover:shadow-xl">
                                
                                <div class="flex items-center gap-8 w-full md:w-1/2">
                                    <div class="w-12 h-12 rounded-xl bg-[var(--bg-primary)] border border-[var(--border-color)] flex items-center justify-center text-[10px] font-black text-cyan-500 italic shadow-inner uppercase">
                                        {{ substr($p->english_name, 0, 2) }}
                                    </div>
                                    <div class="space-y-1">
                                        <h4 class="text-lg font-black uppercase tracking-tighter italic text-[var(--text-main)] group-hover:text-cyan-400 transition-colors">
                                            {{ $p->english_name }}
                                        </h4>
                                        <p class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest opacity-60">
                                            Klasifikasi: {{ $p->type ?? 'Badan_Celestial_Tak_Terdefinisi' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between md:justify-end w-full md:w-1/2 gap-12 mt-6 md:mt-0">
                                    <div class="hidden lg:flex flex-col items-end text-right">
                                        <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] mb-1">ID_Aset</p>
                                        <p class="text-[10px] font-mono font-bold tracking-tighter">PLN-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>

                                    <form method="POST" action="/admin/planets/{{ $p->id }}/toggle" class="relative">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                            class="px-8 py-3 rounded-full text-[9px] font-black uppercase tracking-[0.2em] transition-all duration-500 active:scale-90
                                            {{ $p->published 
                                                ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 hover:bg-emerald-500 hover:text-black' 
                                                : 'bg-white/5 text-[var(--text-muted)] border border-[var(--border-color)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)]' 
                                            }}">
                                            <span class="flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $p->published ? 'bg-emerald-500 animate-pulse' : 'bg-current opacity-30' }}"></span>
                                                {{ $p->published ? 'Akses_Publik' : 'Terbatas' }}
                                            </span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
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
        .animate-spin-slow {
            animation: spin 8s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</x-app-layout>