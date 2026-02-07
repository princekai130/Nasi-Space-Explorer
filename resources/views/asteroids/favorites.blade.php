<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-white selection:text-black transition-colors duration-500 pb-20">
        
        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-10">
                <div class="space-y-4">
                    <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Stored_Intel</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Asteroid <span class="text-[var(--text-main)]">Vault</span>
                    </h1>
                </div>
                
                <div class="flex items-center gap-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] px-10 py-5 rounded-[2.5rem] shadow-sm">
                    <div class="text-right">
                        <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-[0.3em] mb-1 font-bold">Cataloged_Items</p>
                        <p class="text-3xl font-black font-mono tracking-tighter">{{ $favorites->count() }}</p>
                    </div>
                    <div class="h-10 w-[1px] bg-[var(--border-color)]"></div>
                    <div class="text-cyan-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16">
            @if($favorites->count() == 0)
                <div class="flex flex-col items-center justify-center py-48 border-2 border-dashed border-[var(--border-color)] rounded-[3.5rem] bg-[var(--bg-secondary)] opacity-50">
                    <p class="text-[var(--text-muted)] italic tracking-[0.3em] font-light text-xs uppercase text-center">No telemetry data archived in local sector.</p>
                    <a href="/asteroids" class="mt-10 px-8 py-3 bg-[var(--text-main)] text-[var(--bg-primary)] text-[10px] font-black uppercase tracking-[0.4em] rounded-full hover:scale-105 transition-all shadow-lg">Return to Radar</a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($favorites as $f)
                    <div class="group relative bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-8 transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:shadow-2xl">
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8">
                            
                            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-[var(--border-color)] pb-6 lg:pb-0 lg:pr-8">
                                <div class="flex items-center gap-6">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-2xl border border-[var(--border-color)] flex items-center justify-center bg-[var(--bg-primary)] text-[var(--text-muted)] font-mono text-xs">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <div>
                                        <h3 class="text-2xl font-black italic uppercase tracking-tighter group-hover:text-cyan-400 transition-colors leading-none">{{ $f->name }}</h3>
                                        <p class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest mt-2">Vault_Reference: #{{ $f->id }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-5 grid grid-cols-2 md:grid-cols-3 gap-8">
                                <div class="space-y-1">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-bold">Diameter</p>
                                    <p class="text-lg font-black font-mono italic">{{ $f->diameter }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-bold">Miss_Distance</p>
                                    <p class="text-lg font-black font-mono italic">
                                        {{ number_format((float)$f->miss_distance / 1000000, 2) }}<span class="text-[9px] ml-1 opacity-40">M KM</span>
                                    </p>
                                </div>
                                <div class="space-y-1 hidden md:block">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-bold">Threat_Level</p>
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-1.5 rounded-full {{ $f->hazardous ? 'bg-red-500 animate-pulse' : 'bg-emerald-500' }}"></div>
                                        <p class="text-[10px] font-black uppercase tracking-widest {{ $f->hazardous ? 'text-red-500' : 'text-emerald-500' }}">
                                            {{ $f->hazardous ? 'Critical' : 'Nominal' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-3 flex justify-end">
                                <form action="/asteroid-favorites/{{ $f->id }}" method="POST" class="w-full lg:w-auto" onsubmit="return confirm('Initiate permanent purge of this telemetry entry?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full group/btn flex items-center justify-center gap-3 px-8 py-4 bg-red-500/5 border border-red-500/10 text-red-500 hover:bg-red-500 hover:text-white rounded-2xl transition-all duration-300 active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Purge_Entry</span>
                                    </button>
                                </form>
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
            -webkit-text-stroke: 1px rgba(255,255,255,0.2);
        }
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
    </style>
</x-app-layout>