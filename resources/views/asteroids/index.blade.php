<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-white selection:text-black transition-colors duration-500 pb-20">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-cyan-500 rounded-full blur-[150px]"></div>
            </div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-center md:text-left space-y-4">
                    <div class="flex items-center justify-center md:justify-start gap-3">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-500 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-500"></span>
                        </span>
                        <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.6em] uppercase">Deep Space Radar</h4>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Near Earth <span class="text-[var(--text-main)]">Objects</span>
                    </h1>
                </div>
                
                <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] px-10 py-5 rounded-[2.5rem] text-center shadow-sm">
                    <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-[0.3em] mb-2 font-bold">Active_Threats</p>
                    <p class="text-4xl font-black font-mono text-[var(--text-main)] tracking-tighter">{{ count($asteroids) }}</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="space-y-6">
                @foreach($asteroids as $a)
                    <div class="group relative bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-8 transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:shadow-2xl">
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8">
                            
                            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-[var(--border-color)] pb-6 lg:pb-0 lg:pr-8">
                                <div class="flex flex-col gap-2">
                                    <h3 class="text-3xl font-black italic tracking-tighter uppercase group-hover:text-cyan-500 transition-colors leading-none">{{ $a['name'] }}</h3>
                                    <span class="text-[10px] font-mono text-[var(--text-muted)] tracking-widest uppercase">REF: NEO-{{ rand(1000,9999) }}</span>
                                    <div class="mt-4">
                                        <span class="px-4 py-1.5 rounded-full border {{ $a['is_potentially_hazardous_asteroid'] ? 'border-red-500/30 text-red-500 bg-red-500/5 animate-pulse' : 'border-[var(--border-color)] text-[var(--text-muted)]' }} text-[9px] font-black uppercase tracking-[0.2em]">
                                            {{ $a['is_potentially_hazardous_asteroid'] ? 'Threat: Critical' : 'Status: Nominal' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-5 grid grid-cols-2 md:grid-cols-3 gap-8 text-center md:text-left">
                                <div class="space-y-1">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-bold">Miss_Distance</p>
                                    <p class="text-xl font-black font-mono italic">{{ number_format($a['close_approach_data'][0]['miss_distance']['kilometers'] / 1000000, 2) }}<span class="text-[10px] ml-1 opacity-40">M KM</span></p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-bold">Velocity</p>
                                    <p class="text-xl font-black font-mono italic">{{ round($a['close_approach_data'][0]['relative_velocity']['kilometers_per_hour'] / 1000) }}<span class="text-[10px] ml-1 opacity-40">K KM/H</span></p>
                                </div>
                                <div class="space-y-1 hidden md:block">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-bold">Diameter</p>
                                    <p class="text-xl font-black font-mono italic">{{ round($a['estimated_diameter']['meters']['estimated_diameter_max']) }}<span class="text-[10px] ml-1 opacity-40">M</span></p>
                                </div>
                            </div>

                            <div class="lg:col-span-3 flex justify-end">
                                <form action="/asteroid-favorites" method="POST" class="w-full lg:w-auto">
                                    @csrf
                                    <input type="hidden" name="name" value="{{ $a['name'] }}">
                                    <input type="hidden" name="diameter" value="{{ round($a['estimated_diameter']['meters']['estimated_diameter_max']) }} m">
                                    <input type="hidden" name="miss_distance" value="{{ $a['close_approach_data'][0]['miss_distance']['kilometers'] }}">
                                    <input type="hidden" name="hazardous" value="{{ $a['is_potentially_hazardous_asteroid'] ? 1 : 0 }}">
                                    
                                    <button type="submit" class="w-full flex items-center justify-center gap-3 px-8 py-4 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl hover:bg-cyan-500 hover:text-black transition-all duration-300 active:scale-95 shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Archive_Data</span>
                                    </button>
                                </form>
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