<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans transition-colors duration-500 pb-20">
        
        <div class="fixed inset-0 z-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 40px 40px;">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-12">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 border-b border-[var(--border-color)] pb-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] mb-2">Selamat Datang {{ Auth::user()->role ?? 'Unit_Aktif' }}</h4>
                    <h1 class="text-4xl md:text-5xl font-black tracking-tight uppercase italic italic-outline transition-all">
                        Berkas <span class="text-[var(--text-main)]">Personel</span>
                    </h1>
                </div>
                <div class="text-right flex flex-col items-end">
                    <span class="text-[10px] font-mono text-[var(--text-muted)] uppercase tracking-widest mb-1">Token_Sesi</span>
                    <code class="text-xs font-mono bg-[var(--bg-secondary)] border border-[var(--border-color)] px-3 py-1 rounded text-cyan-500 shadow-sm">
                        NASI-{{ strtoupper(substr(md5(Auth::user()->name), 0, 6)) }}
                    </code>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">

                <x-dashboard-stat label="APOD_Tersimpan" :value="$apodCount" unit="Data" />
                <x-dashboard-stat label="Asteroid_Terlacak" :value="$asteroidCount" unit="Objek" />
                <x-dashboard-stat label="Planet_Terpublikasi" :value="$planetCount" unit="Unit" />
                <x-dashboard-stat label="Favorit_Saya" :value="$favoriteCount" unit="Item" />

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-8 space-y-6">
                    <div class="flex items-center gap-4 mb-4">
                        <h2 class="text-xs font-black uppercase tracking-[0.4em] italic">Log_Aktivitas</h2>
                        <div class="h-[1px] flex-1 bg-[var(--border-color)]"></div>
                    </div>

                    <div class="space-y-4">
                        @forelse($lastActivities as $activity)
                        <div class="group bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl p-6">
                            <div class="flex justify-between">
                                <div>
                                    <h3 class="text-sm font-bold uppercase">
                                        Favorit: {{ $activity->title }}
                                    </h3>
                                    <p class="text-xs italic text-[var(--text-muted)]">
                                        {{ Str::limit($activity->explanation ?? 'Data tersimpan', 100) }}
                                    </p>
                                </div>
                                <span class="text-[8px] font-mono opacity-50">
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs italic opacity-40">Belum ada aktivitas.</p>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-[var(--text-main)] text-[var(--bg-primary)] rounded-[2.5rem] p-8 shadow-2xl">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.4em] mb-8 opacity-60">Pusat_Peluncuran</h3>
                        <div class="space-y-6">
                            <a href="/apod" class="group flex items-center justify-between transition-all">
                                <span class="text-lg font-black italic tracking-tighter uppercase group-hover:translate-x-2 transition-transform">Akses APOD</span>
                                <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="h-[1px] bg-[var(--bg-primary)] opacity-10"></div>
                            <a href="/solar-system" class="group flex items-center justify-between transition-all">
                                <span class="text-lg font-black italic tracking-tighter uppercase group-hover:translate-x-2 transition-transform">Luncurkan_3D</span>
                                <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <a href="/asteroids" class="group flex items-center justify-between">
                                <span class="text-lg font-black italic uppercase">
                                    Radar Asteroid
                                </span>
                                →
                            </a>

                            <a href="/planets" class="group flex items-center justify-between">
                                <span class="text-lg font-black italic uppercase">
                                    Database Planet
                                </span>
                                →
                            </a>

                            <a href="/favorites" class="group flex items-center justify-between">
                                <span class="text-lg font-black italic uppercase">
                                    Berkas Favorit
                                </span>
                                →
                            </a>
                        </div>
                    </div>

                    <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-8 space-y-6 shadow-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-[9px] font-black uppercase tracking-widest text-[var(--text-muted)]">Diagnostik_Sistem</span>
                            <span class="flex h-2 w-2 rounded-full bg-cyan-500 animate-pulse shadow-[0_0_8px_rgba(6,182,212,0.5)]"></span>
                        </div>
                        <div class="space-y-4">
                            <div class="space-y-2">
                                @php
                                $sync = min(100, ($apodCount + $asteroidCount + $planetCount));
                                @endphp

                                <div class="text-[10px] font-mono uppercase flex justify-between">
                                    <span>Sinkronisasi_Data</span>
                                    <span>{{ $sync }}%</span>
                                </div>

                                <div class="w-full h-[2px] bg-[var(--border-color)]">
                                    <div class="bg-cyan-500 h-full" style="--sync: {{ $sync }}%; width: var(--sync);"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .italic-outline {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
            opacity: 0.8;
        }
        .dark .italic-outline {
            -webkit-text-stroke: 1px rgba(255,255,255,0.3);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeIn 0.8s ease-out forwards; }
    </style>
</x-app-layout>