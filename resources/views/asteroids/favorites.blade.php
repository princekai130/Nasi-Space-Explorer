<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="relative z-10 max-w-7xl mx-auto px-8 flex flex-col md:flex-row justify-between items-end gap-10">
                <div class="space-y-4">
                    <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Intelijen_Tersimpan</h4>
                    <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Arsip <span class="text-[var(--text-main)]">Asteroid</span>
                    </h1>
                </div>
                
                <div class="flex items-center gap-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] px-12 py-6 rounded-[2.5rem] shadow-sm backdrop-blur-md transition-colors duration-500">
                    <div class="text-right">
                        <p class="text-[9px] text-[var(--text-muted)] uppercase tracking-[0.3em] mb-1 font-bold">Artefak_Terkatalog</p>
                        <p class="text-4xl font-black font-mono text-cyan-500 tracking-tighter">{{ count($favorites) }}</p>
                    </div>
                    <div class="h-10 w-[1px] bg-[var(--border-color)]"></div>
                    <div class="text-cyan-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-[40vw] h-full bg-cyan-500/[0.02] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-8 py-20 relative z-10">
            @if(count($favorites) === 0)
                <div class="flex flex-col items-center justify-center py-48 border-2 border-dashed border-[var(--border-color)] rounded-[3.5rem] bg-[var(--bg-secondary)] opacity-50">
                    <p class="text-[var(--text-muted)] italic tracking-[0.4em] font-light text-xs uppercase text-center leading-loose">
                        Penyimpanan orbital saat ini sedang luring.<br>Tidak ada artefak terdeteksi di sektor lokal.
                    </p>
                    <a href="/asteroids" class="mt-10 px-10 py-4 bg-[var(--text-main)] text-[var(--bg-primary)] text-[10px] font-black uppercase tracking-[0.4em] rounded-full hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl">
                        Kembali_ke_Radar
                    </a>
                </div>
            @else
                <div class="space-y-8">
                    @foreach($favorites as $f)
                    <div class="group relative bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:shadow-2xl">
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-0">
                            
                            {{-- SEKTOR 01: Visual Visual --}}
                            <div class="lg:col-span-3 h-64 lg:h-full relative overflow-hidden bg-black/20">
                                @php
                                    $imgQuery = $f['hazardous'] ? 'asteroid,danger,space' : 'asteroid,space';
                                @endphp
                                <img
                                    src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?auto=format&fit=crop&w=800&q=80"
                                    alt="$f['name']"
                                    class="w-full h-full object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-110 transition-all duration-[2s]"
                                >
                                {{-- Vignette Adaptif --}}
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-[var(--bg-secondary)] opacity-100 transition-colors duration-500"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent opacity-60"></div>

                                {{-- Lencana Bahaya --}}
                                @if($f['hazardous'])
                                    <div class="absolute top-6 left-6 flex items-center gap-2 px-3 py-1.5 bg-red-500 text-black rounded-full shadow-lg">
                                        <span class="w-1.5 h-1.5 rounded-full bg-black animate-pulse"></span>
                                        <span class="text-[9px] font-black uppercase tracking-widest">Berbahaya</span>
                                    </div>
                                @endif
                            </div>

                            {{-- SEKTOR 02: Informasi Inti --}}
                            <div class="lg:col-span-4 p-10 border-b lg:border-b-0 lg:border-r border-[var(--border-color)]">
                                <div class="space-y-4">
                                    <div class="flex items-center gap-4">
                                        <span class="text-[10px] font-mono text-cyan-500 font-bold">#{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <h3 class="text-3xl font-black italic tracking-tighter uppercase group-hover:text-cyan-500 transition-colors leading-none">
                                            {{ $f['name'] }}
                                        </h3>
                                    </div>
                                    <p class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest opacity-60">ID_Arsip: {{ $f['saved_at'] }}</p>
                                    
                                    <div class="pt-4">
                                        <span class="px-4 py-2 rounded-xl border {{ $f['hazardous'] ? 'border-red-500/20 text-red-500 bg-red-500/5' : 'border-[var(--border-color)] text-[var(--text-muted)] bg-[var(--bg-primary)]' }} text-[9px] font-black uppercase tracking-[0.2em] inline-block">
                                            {{ $f['hazardous'] ? 'Prioritas: Kritis' : 'Prioritas: Nominal' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- SEKTOR 03: Telemetri Terarsip --}}
                            <div class="lg:col-span-3 p-10 grid grid-cols-2 gap-8 lg:gap-12">
                                <div class="space-y-1">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-black">Diameter_Arsip</p>
                                    <p class="text-xl font-black font-mono italic tracking-tighter leading-none">
                                        {{ $f['diameter'] }}
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[8px] uppercase tracking-widest text-[var(--text-muted)] font-black">Jarak_Terdekat</p>
                                    <p class="text-xl font-black font-mono italic tracking-tighter leading-none">
                                        {{ number_format((float)$f['miss_distance'] / 1000000, 2) }}
                                        <span class="text-[10px] opacity-40 not-italic ml-1 font-sans">JT KM</span>
                                    </p>
                                </div>
                            </div>

                            {{-- SEKTOR 04: Komando Pembersihan --}}
                            <div class="lg:col-span-2 p-10 lg:pr-12 flex justify-center lg:justify-end">
                                <form
                                    action="/asteroid-favorites/{{ $f['id'] }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus asteroid ini dari arsip?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="w-full group/btn flex items-center justify-center gap-3 px-8 py-5
                                            bg-red-500/5 border border-red-500/10 text-red-500
                                            hover:bg-red-500 hover:text-white rounded-2xl
                                            transition-all duration-300 active:scale-95 shadow-xl">
                                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">
                                            Hapus
                                        </span>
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
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1.2s ease-out forwards; }
    </style>
</x-app-layout>