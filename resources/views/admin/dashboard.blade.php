<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="bg-[var(--bg-primary)] border-b border-[var(--border-color)] sticky top-0 z-50 backdrop-blur-md bg-opacity-80">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse shadow-[0_0_10px_rgba(6,182,212,0.5)]"></div>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">System_Status: Operational</span>
                </div>
                <div class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest">
                    Auth_Level: 01 // Core_v4.2.0
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-16">
            <div class="mb-16">
                <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase mb-3">Central_Authority</h4>
                <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                    Admin <span class="text-[var(--text-main)]">Console</span>
                </h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                
                <div class="md:col-span-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] p-12 relative overflow-hidden group hover:border-cyan-500/50 transition-all duration-700 shadow-sm hover:shadow-2xl">
                    <div class="relative z-10 flex flex-col h-full justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.4em] text-cyan-500 mb-8">Active_Personnel_Network</p>
                            <h3 class="text-slate-400 dark:text-white/40 uppercase font-mono text-[9px] tracking-widest mb-2 italic">Global Registered Units</h3>
                            <p class="text-7xl md:text-9xl font-black text-[var(--text-main)] italic tracking-tighter leading-none">{{ $userCount }}</p>
                        </div>
                        <div class="mt-12 flex items-center gap-4">
                            <span class="text-emerald-500 font-mono text-[10px] font-black uppercase bg-emerald-500/10 px-3 py-1 rounded">+12.4% Net_Growth</span>
                            <div class="h-px flex-1 bg-[var(--border-color)]"></div>
                        </div>
                    </div>
                    <div class="absolute -right-10 -bottom-10 opacity-[0.03] dark:opacity-[0.05] pointer-events-none group-hover:scale-110 transition-transform duration-1000">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-80 h-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>

                <div class="md:col-span-4 grid grid-cols-1 gap-6">
                    <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-8 hover:bg-[var(--bg-primary)] transition-all group">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-[var(--text-muted)] mb-4">Mapped_Planets</p>
                        <div class="flex items-end justify-between">
                            <p class="text-5xl font-black italic tracking-tighter text-[var(--text-main)]">{{ $planetCount }}</p>
                            <div class="p-3 rounded-2xl bg-cyan-500/10 text-cyan-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="1.5"/></svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-8 hover:bg-[var(--bg-primary)] transition-all group">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-[var(--text-muted)] mb-4">Chronicle_Logs</p>
                        <div class="flex items-end justify-between">
                            <p class="text-5xl font-black italic tracking-tighter text-[var(--text-main)]">{{ $articleCount }}</p>
                            <div class="p-3 rounded-2xl bg-purple-500/10 text-purple-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6" stroke-width="1.5"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-12 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] p-10 flex flex-col md:flex-row items-center justify-between group hover:border-[var(--text-muted)] transition-all">
                    <div class="flex items-center gap-10">
                        <div class="p-6 bg-red-500/10 rounded-[2rem] text-red-500 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)]">Global_User_Discoveries</p>
                            <p class="text-5xl font-black text-[var(--text-main)] italic tracking-tighter">{{ $favoriteCount }} <span class="text-xs not-italic font-mono opacity-30 ml-2">DATA_POINTS_COLLECTED</span></p>
                        </div>
                    </div>
                    <div class="hidden lg:block h-20 w-px bg-[var(--border-color)] mx-10"></div>
                    <div class="text-right hidden md:block">
                        <span class="text-[10px] font-mono text-[var(--text-muted)] uppercase tracking-[0.2em] leading-relaxed">Storage_Status: Optimal<br>Redundancy: Active</span>
                    </div>
                </div>

            </div>

            <div class="mt-16 pt-10 border-t border-[var(--border-color)]">
                <h3 class="text-[10px] font-black uppercase tracking-[0.5em] mb-10 text-center opacity-40">System_Command_Center</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                     <button class="group flex items-center justify-between p-8 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-[2rem] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95">
                        <span class="font-black uppercase tracking-[0.3em] text-xs">Personnel_Control</span>
                        <span class="group-hover:translate-x-2 transition-transform">→</span>
                     </button>
                     <button class="group flex items-center justify-between p-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2rem] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all duration-500 active:scale-95">
                        <span class="font-black uppercase tracking-[0.3em] text-xs">Configure_Logs</span>
                        <span class="group-hover:translate-x-2 transition-transform">→</span>
                     </button>
                     <button class="group flex items-center justify-between p-8 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2rem] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all duration-500 active:scale-95">
                        <span class="font-black uppercase tracking-[0.3em] text-xs">Core_Maintenance</span>
                        <span class="group-hover:translate-x-2 transition-transform">→</span>
                     </button>
                </div>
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
        }
    </style>
</x-app-layout>