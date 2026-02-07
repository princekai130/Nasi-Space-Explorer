<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans transition-colors duration-500">
        
        <div class="absolute inset-0 z-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 40px 40px;">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-12">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 border-b border-[var(--border-color)] pb-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] mb-2">Command // Control // {{ Auth::user()->role ?? 'User' }}</h4>
                    <h1 class="text-4xl md:text-5xl font-black tracking-tight uppercase italic italic-outline">
                        Personnel <span class="text-[var(--text-main)]">File</span>
                    </h1>
                </div>
                <div class="text-right flex flex-col items-end">
                    <span class="text-[10px] font-mono text-[var(--text-muted)] uppercase tracking-widest mb-1">Session_Token</span>
                    <code class="text-xs font-mono bg-[var(--bg-secondary)] border border-[var(--border-color)] px-3 py-1 rounded text-cyan-500">
                        NASI-{{ strtoupper(substr(md5(Auth::user()->name), 0, 6)) }}
                    </code>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                @php
                    $stats = [
                        ['label' => 'Missions', 'value' => '12', 'unit' => 'Active'],
                        ['label' => 'Discovery', 'value' => '04', 'unit' => 'Sectors'],
                        ['label' => 'Integrity', 'value' => '98', 'unit' => '%'],
                        ['label' => 'System', 'value' => 'STABLE', 'unit' => 'Core'],
                    ];
                @endphp

                @foreach($stats as $stat)
                <div class="group border-l border-[var(--border-color)] pl-6 py-2 hover:border-cyan-500 transition-all duration-500">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[var(--text-muted)] group-hover:text-cyan-500 transition-colors">{{ $stat['label'] }}</p>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-black italic tracking-tighter">{{ $stat['value'] }}</span>
                        <span class="text-[9px] font-mono opacity-40 uppercase">{{ $stat['unit'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-8 space-y-6">
                    <div class="flex items-center gap-4 mb-4">
                        <h2 class="text-xs font-black uppercase tracking-[0.4em] italic">Mission_Logs</h2>
                        <div class="h-[1px] flex-1 bg-[var(--border-color)]"></div>
                    </div>

                    <div class="space-y-4">
                        @for($i = 0; $i < 3; $i++)
                        <div class="group bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl p-6 hover:border-cyan-500/50 transition-all duration-300">
                            <div class="flex justify-between items-start gap-4">
                                <div class="space-y-2">
                                    <div class="flex items-center gap-3">
                                        <span class="text-[10px] font-mono text-cyan-500">#0{{ $i+1 }}</span>
                                        <h3 class="text-sm font-bold uppercase tracking-tight group-hover:text-cyan-500 transition-colors">Anomaly Detection Grid_{{ 186 + $i }}f</h3>
                                    </div>
                                    <p class="text-xs text-[var(--text-muted)] leading-relaxed line-clamp-2 italic">Data transmission received from autonomous probe. Gravitational shifts confirmed in sector grid. All modules nominal.</p>
                                </div>
                                <span class="text-[8px] font-mono text-[var(--text-muted)] bg-[var(--bg-primary)] border border-[var(--border-color)] px-2 py-1 rounded uppercase whitespace-nowrap">2H_AGO</span>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-[var(--text-main)] text-[var(--bg-primary)] rounded-3xl p-8 shadow-xl">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.4em] mb-8 opacity-60">Deployment_Center</h3>
                        <div class="space-y-6">
                            <a href="/apod" class="group flex items-center justify-between">
                                <span class="text-lg font-black italic tracking-tighter uppercase group-hover:translate-x-2 transition-transform">Access APOD</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <div class="h-[1px] bg-[var(--bg-primary)] opacity-10"></div>
                            <a href="/solar-system" class="group flex items-center justify-between">
                                <span class="text-lg font-black italic tracking-tighter uppercase group-hover:translate-x-2 transition-transform">Launch Solar_3D</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>

                    <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-3xl p-8 space-y-6">
                        <div class="flex justify-between items-center">
                            <span class="text-[9px] font-black uppercase tracking-widest">Diagnostics</span>
                            <span class="flex h-2 w-2 rounded-full bg-cyan-500 animate-pulse"></span>
                        </div>
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <div class="flex justify-between text-[10px] font-mono text-[var(--text-muted)] uppercase">
                                    <span>Sync_Status</span>
                                    <span class="text-[var(--text-main)]">94%</span>
                                </div>
                                <div class="w-full bg-[var(--border-color)] h-[2px] rounded-full overflow-hidden">
                                    <div class="bg-cyan-500 h-full w-[94%]"></div>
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
    </style>
</x-app-layout>