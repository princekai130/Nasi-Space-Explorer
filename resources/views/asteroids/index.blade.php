<x-app-layout>
    <div
        x-data="asteroidSearch(@js($asteroids))"
        x-cloak
        class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-20"
    >
        
        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-cyan-500 rounded-full blur-[150px]"></div>
            </div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-center md:text-left space-y-4">
                    <div class="flex items-center justify-center md:justify-start gap-3">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-500 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-cyan-500"></span>
                        </span>
                        <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase">Deep_Space_Radar</h4>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Objek Terdekat <span class="text-[var(--text-main)]">Bumi</span>
                    </h1>
                </div>

                <div class="relative max-w-xl mx-auto mt-10">
                    <input
                        x-model="search"
                        type="text"
                        placeholder="Cari asteroid (contoh: Apophis, Bennu...)"
                        class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)]
                            rounded-2xl px-8 py-4 text-sm font-bold uppercase tracking-widest
                            placeholder:opacity-30 focus:ring-1 focus:ring-cyan-500
                            focus:border-cyan-500 outline-none transition-all"
                    >
                </div>
                
                <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] px-12 py-6 rounded-[2.5rem] text-center shadow-sm backdrop-blur-md">
                    <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-[0.3em] mb-2 font-bold">Jumlah_Pelacakan_Langsung</p>
                    <p class="text-5xl font-black font-mono text-cyan-500 tracking-tighter">{{ count($asteroids) }}</p>
                </div>
            </div>
        </div>

        <template x-if="filteredAsteroids().length === 0">
            <div class="py-32 border-2 border-dashed border-[var(--border-color)]
                        rounded-[3.5rem] bg-[var(--bg-secondary)]
                        text-center opacity-50">
                <p class="text-[10px] font-mono uppercase tracking-[0.3em] italic">
                    Tidak ada asteroid terdeteksi…
                </p>
            </div>
        </template>

        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="space-y-8">
                <template x-for="(a, index) in filteredAsteroids()" :key="a.id">
                    <div class="group relative bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:shadow-2xl">
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-0">
                            
                            {{-- VISUAL SECTOR: Asteroid Preview --}}
                            <div class="lg:col-span-3 h-64 lg:h-full relative overflow-hidden bg-black/20">
                                <img
                                    src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?auto=format&fit=crop&w=800&q=80"
                                    :alt="a.name"
                                    class="w-full h-full object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-110 transition-all duration-[2s]"
                                >
                                {{-- Adaptive Vignette --}}
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-[var(--bg-secondary)] opacity-100 transition-colors duration-500"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent opacity-60"></div>

                                {{-- Hazard Overlay --}}
                                <template x-if="a.hazardous">
                                    <div class="absolute top-6 left-6 flex items-center gap-2 px-3 py-1.5 bg-red-500 text-black rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-black animate-pulse"></span>
                                        <span class="text-[9px] font-black uppercase tracking-widest">Hazardous</span>
                                    </div>
                                </template>

                            </div>

                            {{-- DATA SECTOR: Core Info --}}
                            <div class="lg:col-span-4 p-10 border-b lg:border-b-0 lg:border-r border-[var(--border-color)]">
                                <div class="space-y-4">
                                    <div>
                                        <h3
                                            class="text-3xl font-black italic tracking-tighter uppercase group-hover:text-cyan-500 transition-colors leading-none mb-2"
                                            x-text="a.name">
                                        </h3>
                                        <span
                                        class="text-[10px] font-mono text-[var(--text-muted)] tracking-[0.2em] uppercase opacity-60"
                                        x-text="'Object_Ref: NEO-' + String(index + 1).padStart(4, '0')">
                                        </span>
                                    </div>
                                    
                                    <div class="pt-4">
                                        <span
                                            class="px-4 py-2 rounded-xl border text-[9px] font-black uppercase tracking-[0.2em]"
                                            :class="a.hazardous
                                                ? 'border-red-500/20 text-red-500 bg-red-500/5'
                                                : 'border-[var(--border-color)] text-[var(--text-muted)] bg-[var(--bg-primary)]'"
                                            x-text="a.hazardous ? 'Threat_Priority: High' : 'Threat_Priority: Zero'">
                                            </span>
                                    </div>
                                </div>
                            </div>

                            {{-- METRICS SECTOR: Telemetry --}}
                            <div class="space-y-1">
                                <p class="text-xl font-black font-mono italic">
                                    <span x-text="(a.miss_distance / 1000000).toFixed(2)"></span>
                                    <span class="text-[10px] opacity-40 ml-1">M KM</span>
                                </p>
                            </div>

                            <div class="space-y-1">
                                <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-black">
                                    Velocity
                                </p>
                                <p class="text-xl font-black font-mono italic">
                                    <span x-text="Math.round(a.velocity / 1000)"></span>
                                    <span class="text-[10px] opacity-40 ml-1">K KM/H</span>
                                </p>
                            </div>


                            {{-- ACTION SECTOR: Command --}}
                            <div class="lg:col-span-2 p-10 lg:pr-12 flex justify-center lg:justify-end">
                                <form action="/asteroid-favorites" method="POST" class="w-full lg:w-auto">
                                    @csrf
                                    <input type="hidden" name="name" :value="a.name">
                                    <input type="hidden" name="diameter" :value="Math.round(a.diameter) + ' m'">
                                    <input type="hidden" name="miss_distance" :value="a.miss_distance">
                                    <input type="hidden" name="hazardous" :value="a.hazardous ? 1 : 0">
                                    
                                    <button type="submit" class="w-full flex items-center justify-center gap-3 px-8 py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl hover:bg-cyan-500 hover:text-black transition-all duration-300 active:scale-95 shadow-xl group/btn">
                                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Arsipkan</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </template>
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
            opacity: 1;
        }
    </style>
</x-app-layout>