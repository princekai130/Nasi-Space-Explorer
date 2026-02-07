<x-app-layout>
    <div class="min-h-screen bg-[#020617] text-slate-200 font-sans pb-20 selection:bg-cyan-500/30">
        
        <div class="relative py-14 overflow-hidden border-b border-white/5 bg-black/40">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-6 relative z-10">
                <div>
                    <h4 class="text-cyan-400 font-mono text-xs tracking-[0.4em] uppercase mb-3 font-bold">Catalog Management</h4>
                    <h1 class="text-5xl font-black tracking-tighter italic uppercase text-white">
                        Celestial <span class="text-slate-500">Assets</span>
                    </h1>
                </div>
                
                <a href="/admin/planets/create" class="group relative inline-flex items-center gap-3 px-8 py-4 bg-white text-black font-black uppercase tracking-widest text-xs rounded-2xl hover:bg-cyan-400 transition-all duration-500 shadow-xl shadow-white/5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    Register New Planet
                </a>
            </div>
            <div class="absolute top-0 right-0 w-[500px] h-full bg-blue-600/5 blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($planets as $p)
                <div class="group relative flex flex-col bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:shadow-2xl hover:shadow-cyan-500/10">
                    
                    <div class="relative h-64 overflow-hidden bg-black/40">
                        <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80 group-hover:opacity-100">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-transparent to-transparent"></div>
                        
                        <div class="absolute top-6 left-6 px-4 py-1.5 bg-black/50 backdrop-blur-md border border-white/10 rounded-full text-[10px] font-mono text-slate-400 uppercase tracking-widest">
                            ID: PL-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="p-8 flex-1">
                        <h3 class="text-3xl font-bold text-white mb-3 italic tracking-tight uppercase">{{ $p->name }}</h3>
                        <p class="text-slate-400 text-sm leading-relaxed line-clamp-2 font-light mb-6">
                            {{ $p->description }}
                        </p>
                        
                        <div class="flex items-center gap-3 pt-6 border-t border-white/5">
                            <a href="/admin/planets/{{ $p->id }}/edit" class="flex-1 flex items-center justify-center gap-2 py-3 bg-white/5 border border-white/10 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-300 hover:bg-white hover:text-black transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Modify
                            </a>

                            <form action="/admin/planets/{{ $p->id }}" method="POST" class="flex-shrink-0" onsubmit="return confirm('Erase this celestial body from archives?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-3 bg-red-500/10 text-red-500 border border-red-500/20 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>