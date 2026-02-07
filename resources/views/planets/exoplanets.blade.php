<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-white selection:text-black transition-colors duration-500">
        
        <div class="fixed inset-0 z-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)]">
            <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
                <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase mb-4 animate-fade-in">Deep_Space_Archive</h4>
                
                <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive mb-6 transition-all">
                    Exoplanet <span class="text-[var(--text-main)]">Registry</span>
                </h1>
                
                <p class="max-w-xl mx-auto text-[var(--text-muted)] text-sm md:text-base font-light leading-relaxed tracking-wide italic">
                    Katalog sistematis objek di luar tata surya. Data teknis disinkronisasi secara real-time melalui NASA Exoplanet Archive.
                </p>
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-16 pb-32">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($planets as $p)
                <div class="group relative">
                    <div class="relative h-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2rem] p-8 transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:-translate-y-1 shadow-sm hover:shadow-xl">
                        
                        <div class="flex justify-between items-center mb-8">
                            <div class="text-cyan-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    <path d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H10a1 1 0 01-1-1v-4z" />
                                </svg>
                            </div>
                            <span class="text-[10px] font-mono font-bold px-3 py-1 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-full uppercase tracking-widest text-[var(--text-muted)]">
                                DISC_{{ $p['disc_year'] }}
                            </span>
                        </div>

                        <h3 class="text-2xl font-black text-[var(--text-main)] mb-1 tracking-tight uppercase italic group-hover:text-cyan-500 transition-colors">
                            {{ $p['pl_name'] }}
                        </h3>
                        <p class="text-[var(--text-muted)] text-[9px] font-bold uppercase tracking-[0.3em] mb-8 flex items-center gap-2">
                            <span class="w-1 h-1 rounded-full bg-cyan-500"></span>
                            System: {{ $p['hostname'] }}
                        </p>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1 border-l border-[var(--border-color)] pl-4">
                                <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)]">Radius</p>
                                <p class="text-lg font-black italic">
                                    {{ $p['pl_rade'] ?? '0.00' }} <span class="text-[9px] opacity-40 not-italic">R⊕</span>
                                </p>
                            </div>
                            <div class="space-y-1 border-l border-[var(--border-color)] pl-4">
                                <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)]">Orbit_Period</p>
                                <p class="text-lg font-black italic">
                                    {{ number_format((float)($p['pl_orbper'] ?? 0), 1) }} <span class="text-[9px] opacity-40 not-italic uppercase">Days</span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-10 pt-6 border-t border-[var(--border-color)] flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-cyan-500 cursor-pointer hover:text-[var(--text-main)] transition-colors">
                                View_Telemetry →
                            </span>
                            <div class="text-[9px] font-mono text-[var(--text-muted)] opacity-50 uppercase">
                                OBJ_{{ rand(100,999) }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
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
            -webkit-text-stroke: 1px rgba(255,255,255,0.2);
        }
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
    </style>
</x-app-layout>