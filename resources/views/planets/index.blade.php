<x-app-layout>
    {{-- Inisialisasi Alpine.js untuk data planet --}}
    <div
        x-data="planetSearch(@js($planets))"
        x-cloak
    >
        
        <div class="fixed inset-0 z-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-24 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="relative z-10 max-w-7xl mx-auto px-8">
                <div class="flex flex-col md:flex-row justify-between items-end gap-10 mb-16">
                    <div class="space-y-4">
                        <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Indeks_Planet_Sistem</h4>
                        <h1 class="text-6xl md:text-8xl font-black tracking-tighter uppercase italic italic-adaptive leading-none transition-all">
                            Jelajah <span class="text-[var(--text-main)]">Planet</span>
                        </h1>
                        <p class="max-w-xl text-[var(--text-muted)] text-sm font-light leading-relaxed italic tracking-wide">
                            Akses mendalam ke data fisik dan karakteristik orbital objek celestial utama dalam jangkauan radar sistem.
                        </p>
                    </div>
                    
                    <div class="hidden md:flex items-center gap-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] px-10 py-5 rounded-[2.5rem] shadow-sm">
                        <div class="text-right">
                            <p class="text-[8px] text-[var(--text-muted)] uppercase tracking-[0.3em] mb-1 font-bold">Unit_Terfilter</p>
                            <p class="text-3xl font-black font-mono tracking-tighter text-cyan-500" x-text="filteredPlanets().length"></p>
                        </div>
                        <div class="h-10 w-px bg-[var(--border-color)]"></div>
                        <div class="text-cyan-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 7v5l3 3" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="relative max-w-2xl group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500/20 to-purple-500/20 rounded-2xl blur opacity-25 group-focus-within:opacity-100 transition duration-1000"></div>
                    <div class="relative flex items-center">
                        <div class="absolute left-6 text-[var(--text-muted)] group-focus-within:text-cyan-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input 
                            x-model="search" 
                            type="text" 
                            placeholder="Cari identitas planet (contoh: Mars, Venus...)"
                            class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl pl-16 pr-8 py-5 text-sm font-bold uppercase tracking-widest placeholder:opacity-20 focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition-all"
                        >
                        <div class="absolute right-6 flex items-center gap-2 pointer-events-none opacity-20" x-show="search.length > 0">
                            <span class="text-[8px] font-mono uppercase tracking-widest">Filtering</span>
                            <div class="w-1 h-1 rounded-full bg-cyan-500 animate-ping"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-[50vw] h-full bg-cyan-500/[0.02] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-8 py-20 relative z-10">
      

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <template x-for="(p, index) in filteredPlanets()" :key="p.id">
                    <div class="group relative animate-fade-in">
                        <div class="relative h-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:-translate-y-2 hover:shadow-2xl">
                            
                            <div class="relative h-64 overflow-hidden bg-black/20">
                                <img
                                    :src="p.image_url"
                                    :alt="p.english_name || p.name"
                                    x-on:error="event.target.src = 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa'"
                                    class="w-full h-full object-cover grayscale opacity-70
                                          group-hover:grayscale-0 group-hover:opacity-100
                                          group-hover:scale-110 transition-all duration-[2s]"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent opacity-90 transition-colors duration-500"></div>
                                
                                <div class="absolute top-8 left-8">
                                    <span class="px-4 py-1.5 bg-[var(--bg-primary)] border border-[var(--border-color)] text-[10px] font-mono font-bold text-cyan-500 uppercase tracking-widest rounded-full backdrop-blur-md"
                                          x-text="'NODE_0' + (index + 1)">
                                    </span>
                                </div>
                            </div>

                            <div class="p-10">
                                <div class="mb-6 flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></div>
                                    <span class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)]">Objek_Celestial_Terverifikasi</span>
                                </div>

                                <h3 class="text-4xl font-black text-[var(--text-main)] mb-10 tracking-tighter uppercase italic leading-none group-hover:text-cyan-500 transition-colors"
                                    x-text="p.name">
                                </h3>

                                <div class="pt-8 border-t border-[var(--border-color)]">
                                    <a :href="'/planets/' + p.id" class="group/btn flex items-center justify-between text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] hover:text-cyan-500 transition-all">
                                        <span>Lihat Detail Planet</span>
                                        <span class="transform group-hover/btn:translate-x-2 transition-transform duration-300">→</span>
                                    </a>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 w-full h-[2px] bg-cyan-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-700 origin-left"></div>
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
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
    </style>
</x-app-layout>