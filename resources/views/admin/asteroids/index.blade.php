<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">NEO_Database_Sync</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Asteroid <span class="text-[var(--text-main)]">Terminal</span>
                    </h1>
                </div>
                <div class="hidden md:block">
                    <span class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest border border-[var(--border-color)] px-5 py-2 rounded-full backdrop-blur-sm">
                        Source: NASA_NeoWs_API
                    </span>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-[35vw] h-full bg-blue-500/[0.03] blur-[100px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-12 relative z-10">
            
            {{-- REFINED STATUS MESSAGES --}}
            @if (session('success'))
                <div class="mb-10 flex items-center gap-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/5 p-6 text-emerald-500 transition-all animate-fade-in">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/10 text-xs">✓</span>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] italic">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-10 rounded-2xl border border-red-500/20 bg-red-500/5 p-8 text-red-500 transition-all animate-fade-in">
                    <div class="flex items-center gap-3 mb-4 text-[10px] font-black uppercase tracking-[0.3em]">
                        <span>Sync_Failure_Detected</span>
                    </div>
                    <p class="text-[10px] font-mono uppercase tracking-tighter opacity-80">>> {{ $errors->first() }}</p>
                </div>
            @endif

            <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-10 mb-16 shadow-sm group hover:border-cyan-500/20 transition-all">
                <form method="POST" action="/admin/asteroids/fetch" class="space-y-8">
                    @csrf
                    <div class="flex flex-col lg:flex-row items-end gap-8">
                        <div class="w-full lg:w-1/3 space-y-3">
                            <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ now()->subDays(3)->toDateString() }}" required
                                   class="w-full px-6 py-4 rounded-2xl bg-[var(--bg-primary)] border border-[var(--border-color)] text-sm font-mono tracking-widest text-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-all">
                        </div>
                        
                        <div class="w-full lg:w-1/3 space-y-3">
                            <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ now()->toDateString() }}" required
                                   class="w-full px-6 py-4 rounded-2xl bg-[var(--bg-primary)] border border-[var(--border-color)] text-sm font-mono tracking-widest text-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-all">
                        </div>

                        <div class="w-full lg:w-1/3">
                            <button type="submit"
                                    class="w-full py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl text-[10px] font-black uppercase tracking-[0.4em] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95">
                                Fetch
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-[var(--border-color)] opacity-40">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.5"/></svg>
                        <p class="text-[8px] font-bold uppercase tracking-[0.2em]">API_Constraint: Maksimal Rentang 7 hari.</p>
                    </div>
                </form>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between px-6 mb-6">
                    <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-40">Observation_Logs</h3>
                    <span class="text-[9px] font-mono opacity-30">{{ count($asteroids) }} RECORDS_MIRRORED</span>
                </div>

                @if(count($asteroids) === 0)
                    <div class="py-24 border border-dashed border-[var(--border-color)] rounded-[3rem] text-center bg-[var(--bg-secondary)] opacity-50">
                        <p class="text-[10px] font-mono uppercase tracking-widest italic text-[var(--text-muted)]">No telemetry data mirrored...</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($asteroids as $a)
                            <div class="group flex flex-col md:flex-row items-center justify-between p-6 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl hover:border-cyan-500/30 transition-all duration-300">
                                <div class="flex items-center gap-8 w-full md:w-1/2">
                                    <span class="text-[10px] font-mono text-cyan-500 font-black min-w-[90px]">
                                        {{ $a->close_approach_date }}
                                    </span>
                                    <div class="h-8 w-px bg-[var(--border-color)] hidden md:block"></div>
                                    <h4 class="text-sm font-black uppercase tracking-tighter italic text-[var(--text-main)] group-hover:text-cyan-400 transition-colors">
                                        {{ $a->name }}
                                    </h4>
                                </div>
                                
                                <div class="flex items-center gap-12 mt-4 md:mt-0">
                                    <div class="flex items-center gap-3">
                                        <div class="w-1.5 h-1.5 rounded-full {{ $a->is_hazardous ? 'bg-red-500 animate-pulse' : 'bg-emerald-500' }}"></div>
                                        <span class="text-[9px] font-black uppercase tracking-[0.2em] {{ $a->is_hazardous ? 'text-red-500' : 'text-emerald-500' }}">
                                            {{ $a->is_hazardous ? 'Threat: Hazardous' : 'Status: Nominal' }}
                                        </span>
                                    </div>
                                    <div class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-tighter hidden lg:block">
                                        Ref_ID: NEO-{{ rand(1000,9999) }}
                                    </div>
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
    </style>
</x-app-layout>