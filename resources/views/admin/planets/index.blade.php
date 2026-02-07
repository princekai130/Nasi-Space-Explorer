<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">System_Asset_Manager</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Celestial <span class="text-[var(--text-main)]">Assets</span>
                    </h1>
                </div>
                
                <a href="/admin/planets/create" class="group flex items-center gap-4 px-10 py-5 bg-[var(--text-main)] text-[var(--bg-primary)] font-black uppercase tracking-[0.4em] text-[10px] rounded-2xl hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                    Register_New_Planet
                </a>
            </div>
            <div class="absolute top-0 right-0 w-[40vw] h-full bg-cyan-500/[0.03] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($planets as $p)
                <div class="group relative">
                    <div class="relative h-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:shadow-2xl">
                        
                        <div class="relative h-48 overflow-hidden bg-black/20">
                            <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-110 opacity-80 group-hover:opacity-100">
                            <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent"></div>
                            
                            <div class="absolute top-6 left-6 px-4 py-1.5 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-full text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest">
                                ID: PL-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>

                        <div class="p-8 flex flex-col h-[calc(100%-12rem)]">
                            <div class="flex-1">
                                <h3 class="text-2xl font-black text-[var(--text-main)] mb-3 italic tracking-tight uppercase group-hover:text-cyan-500 transition-colors">
                                    {{ $p->name }}
                                </h3>
                                <p class="text-[var(--text-muted)] text-xs leading-relaxed line-clamp-3 font-light mb-6">
                                    {{ $p->description }}
                                </p>
                            </div>
                            
                            <div class="flex items-center gap-3 pt-6 border-t border-[var(--border-color)]">
                                <a href="/admin/planets/{{ $p->id }}/edit" class="flex-1 flex items-center justify-center gap-3 py-3.5 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-xl text-[10px] font-black uppercase tracking-[0.3em] text-[var(--text-main)] hover:bg-cyan-500 hover:text-black hover:border-cyan-500 transition-all active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Modify
                                </a>

                                <form action="/admin/planets/{{ $p->id }}" method="POST" class="flex-shrink-0" onsubmit="return confirm('Erase this celestial body from archives?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-3.5 bg-red-500/5 text-red-500 border border-red-500/10 rounded-xl hover:bg-red-500 hover:text-white transition-all active:scale-90">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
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
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.2);
        }
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
    </style>
</x-app-layout>