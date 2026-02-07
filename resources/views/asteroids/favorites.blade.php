<x-app-layout>
    <div class="min-h-screen bg-black text-white font-sans selection:bg-white selection:text-black pb-20">
        
        <div class="relative py-20 overflow-hidden border-b border-white/10 bg-black">
            <div class="relative z-10 max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                    <div class="space-y-4">
                        <h4 class="text-white/20 font-bold text-[10px] tracking-[0.8em] uppercase animate-fade-in">Stored Intel</h4>
                        <h1 class="text-6xl font-black tracking-tighter uppercase italic italic-outline">
                            Asteroid <span class="text-white">Vault</span>
                        </h1>
                    </div>
                    <div class="text-right flex items-center gap-6 bg-white/[0.03] border border-white/10 px-8 py-4 rounded-[2rem]">
                        <div>
                            <p class="text-[8px] text-white/20 uppercase tracking-[0.3em] mb-1">Cataloged_Items</p>
                            <p class="text-2xl font-black font-mono tracking-tighter">{{ $favorites->count() }}</p>
                        </div>
                        <div class="h-8 w-[1px] bg-white/10"></div>
                        <div class="text-white/40">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16">
            @if($favorites->count() == 0)
                <div class="flex flex-col items-center justify-center py-40 border border-dashed border-white/5 rounded-[3rem]">
                    <p class="text-white/20 italic tracking-[0.3em] font-light text-xs uppercase">No telemetry data archived.</p>
                    <a href="/asteroids" class="mt-8 text-[9px] font-black uppercase tracking-[0.4em] text-white hover:text-white/60 transition-all border-b border-white pb-1">Return to Radar</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($favorites as $f)
                    <div class="group relative bg-[#050505] border border-white/[0.05] rounded-[2.5rem] p-8 flex flex-col md:flex-row items-center justify-between transition-all duration-500 hover:border-white/20 hover:bg-[#0a0a0a]">
                        
                        <div class="flex items-center gap-8 w-full md:w-1/4 mb-6 md:mb-0">
                            <div class="flex-shrink-0 w-12 h-12 rounded-2xl border border-white/5 flex items-center justify-center bg-white/[0.02] text-white/40 group-hover:text-white transition-colors">
                                <span class="font-mono text-xs">{{ $loop->iteration }}</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-black italic uppercase tracking-tighter group-hover:text-cyan-400 transition-colors">{{ $f->name }}</h3>
                                <p class="text-[9px] font-mono text-white/20 uppercase tracking-widest mt-1">Status: Operational</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-12 flex-1 px-0 md:px-12 w-full mb-6 md:mb-0">
                            <div class="space-y-1">
                                <p class="text-[8px] uppercase tracking-[0.3em] text-white/20 font-bold">Diameter</p>
                                <p class="text-sm font-mono text-white/80 italic tracking-tighter">{{ $f->diameter }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[8px] uppercase tracking-[0.3em] text-white/20 font-bold">Miss_Distance</p>
                                <p class="text-sm font-mono text-white/80 italic tracking-tighter">{{ number_format((float)$f->miss_distance, 0) }} <span class="text-white/20 text-[10px]">KM</span></p>
                            </div>
                            <div class="space-y-1 hidden lg:block">
                                <p class="text-[8px] uppercase tracking-[0.3em] text-white/20 font-bold">Hazard_Status</p>
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 rounded-full {{ $f->hazardous ? 'bg-red-500 animate-pulse shadow-[0_0_8px_rgba(239,68,68,0.8)]' : 'bg-white/20' }}"></div>
                                    <p class="text-[10px] font-black uppercase tracking-widest {{ $f->hazardous ? 'text-red-500' : 'text-white/40' }}">
                                        {{ $f->hazardous ? 'CRITICAL' : 'NOMINAL' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 w-full md:w-auto">
                            <form action="/asteroid-favorites/{{ $f->id }}" method="POST" class="w-full" onsubmit="return confirm('Eject this entry from local vault?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full md:w-auto flex items-center justify-center gap-3 px-8 py-3 bg-white/5 border border-white/10 text-white hover:bg-red-900 hover:text-white hover:border-red-900 rounded-xl transition-all duration-300 group/btn active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-40 group-hover/btn:opacity-100 transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span class="text-[9px] font-black uppercase tracking-[0.3em]">Purge_Entry</span>
                                </button>
                            </form>
                        </div>

                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        .italic-outline {
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.15);
            color: transparent;
        }
    </style>
</x-app-layout>