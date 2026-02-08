<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="fixed inset-0 z-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
                <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase mb-4 animate-fade-in">Deep_Space_Archive</h4>
                
                <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive mb-6 transition-all">
                    Exoplanet <span class="text-[var(--text-main)]">Registry</span>
                </h1>
                
                <p class="max-w-xl mx-auto text-[var(--text-muted)] text-sm md:text-base font-light leading-relaxed tracking-wide italic">
                    Katalog sistematis objek di luar tata surya. Data teknis disinkronisasi secara real-time melalui NASA Exoplanet Archive.
                </p>
            </div>
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[60vw] h-full bg-cyan-500/[0.03] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($planets as $p)
                <div class="group relative">
                    <div class="relative h-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:-translate-y-2 shadow-sm hover:shadow-2xl">
                        
                        <h3 class="text-2xl font-black uppercase italic">
                            {{ $p->english_name }}
                        </h3>

                        <p class="text-[9px] uppercase tracking-widest text-[var(--text-muted)]">
                            Type: {{ strtoupper($p->type) }}
                        </p>

                        <div class="grid grid-cols-2 gap-6 mt-6">
                            <div class="border-l pl-4">
                                <p class="text-[8px] uppercase text-[var(--text-muted)]">Radius</p>
                                <p class="text-xl font-black italic">
                                    {{ number_format($p->radius, 0) }}
                                    <span class="text-[9px] opacity-40">km</span>
                                </p>
                            </div>

                            <div class="border-l pl-4">
                                <p class="text-[8px] uppercase text-[var(--text-muted)]">Gravity</p>
                                <p class="text-xl font-black italic">
                                    {{ $p->gravity }}
                                    <span class="text-[9px] opacity-40">m/s²</span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 text-[9px] uppercase tracking-widest text-[var(--text-muted)]">
                            Moons: {{ $p->moons }}
                        </div>


                            <div class="pt-6 border-t border-[var(--border-color)] flex items-center justify-between">
                                <button class="group/btn flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-cyan-500 hover:text-[var(--text-main)] transition-colors">
                                    Analyze_Telemetry 
                                    <span class="group-hover/btn:translate-x-1 transition-transform">→</span>
                                </button>
                                <div class="text-[9px] font-mono text-[var(--text-muted)] opacity-30 uppercase">
                                    REF_{{ rand(100,999) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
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
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.2);
        }
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
            opacity: 1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1.2s ease-out forwards; }
    </style>
</x-app-layout>