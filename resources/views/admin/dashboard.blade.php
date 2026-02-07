<x-app-layout>
    <div class="min-h-screen bg-[#020617] text-slate-200 font-sans pb-20 selection:bg-cyan-500/30">
        
        <div class="bg-black/40 border-b border-white/5 backdrop-blur-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse shadow-[0_0_8px_rgba(6,182,212,0.8)]"></div>
                    <span class="text-[10px] font-mono uppercase tracking-[0.3em] text-cyan-400 font-bold">System Status: Operational</span>
                </div>
                <div class="text-[10px] font-mono text-slate-500 uppercase">
                    Core Engine v4.2.0-Alpha
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-12">
            <div class="mb-12">
                <h4 class="text-slate-500 font-mono text-xs tracking-[0.4em] uppercase mb-2">Central Authority</h4>
                <h1 class="text-5xl font-black tracking-tighter italic uppercase text-white">
                    Command <span class="text-cyan-500">Dashboard</span>
                </h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                
                <div class="md:col-span-2 md:row-span-2 relative group overflow-hidden bg-gradient-to-br from-slate-900 to-black border border-white/10 rounded-[2.5rem] p-10 flex flex-col justify-between shadow-2xl transition-all hover:border-cyan-500/40">
                    <div class="absolute -right-10 -bottom-10 opacity-5 group-hover:opacity-10 transition-opacity">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-64 h-64" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    
                    <div>
                        <div class="w-12 h-12 bg-cyan-500/10 rounded-2xl flex items-center justify-center border border-cyan-500/20 text-cyan-400 mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-slate-400 uppercase font-mono text-xs tracking-widest font-bold">Total Personnel</h3>
                        <p class="text-7xl font-black text-white italic tracking-tighter mt-2">{{ $userCount }}</p>
                    </div>
                    <div class="mt-8 flex items-center gap-2">
                        <span class="text-emerald-500 text-xs font-bold font-mono">+12% from last cycle</span>
                    </div>
                </div>

                <div class="bg-white/5 backdrop-blur-md border border-white/5 rounded-[2.5rem] p-8 hover:bg-white/[0.07] transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-blue-500/10 rounded-xl text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Mapped Planets</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $planetCount }}</p>
                </div>

                <div class="bg-white/5 backdrop-blur-md border border-white/5 rounded-[2.5rem] p-8 hover:bg-white/[0.07] transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-purple-500/10 rounded-xl text-purple-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Chronicle Logs</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $articleCount }}</p>
                </div>

                <div class="md:col-span-2 bg-white/5 backdrop-blur-md border border-white/5 rounded-[2.5rem] p-8 flex items-center justify-between group hover:border-cyan-500/30 transition-all">
                    <div class="flex items-center gap-6">
                        <div class="p-4 bg-red-500/10 rounded-2xl text-red-500 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">User Discoveries</p>
                            <p class="text-4xl font-black text-white italic">{{ $favoriteCount }}</p>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <span class="text-[10px] font-mono text-slate-500 uppercase tracking-widest">Global Vault Stats</span>
                    </div>
                </div>

            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                 <button class="flex items-center justify-center gap-3 p-6 bg-white text-black font-bold rounded-2xl hover:bg-cyan-400 transition-all uppercase tracking-widest text-xs shadow-lg shadow-white/5">
                    Manage Users
                 </button>
                 <button class="flex items-center justify-center gap-3 p-6 bg-white/5 border border-white/10 text-white font-bold rounded-2xl hover:bg-white/10 transition-all uppercase tracking-widest text-xs">
                    Configure Archives
                 </button>
                 <button class="flex items-center justify-center gap-3 p-6 bg-white/5 border border-white/10 text-white font-bold rounded-2xl hover:bg-white/10 transition-all uppercase tracking-widest text-xs">
                    System Maintenance
                 </button>
            </div>
        </div>
    </div>
</x-app-layout>