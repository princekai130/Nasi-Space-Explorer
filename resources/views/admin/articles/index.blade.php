<x-app-layout>
    <div class="min-h-screen bg-[#030712] text-slate-200 font-sans pb-20 selection:bg-cyan-500/30">
        
        <div class="relative py-16 overflow-hidden border-b border-white/5 bg-black/40">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8 relative z-10">
                <div class="text-center md:text-left">
                    <h4 class="text-cyan-400 font-mono text-xs tracking-[0.4em] uppercase mb-3 font-bold">Content Management</h4>
                    <h1 class="text-5xl font-black tracking-tighter italic uppercase text-white">
                        Archival <span class="text-slate-500">Logs</span>
                    </h1>
                </div>
                
                <a href="/admin/articles/create" class="group relative inline-flex items-center gap-3 px-8 py-4 bg-white text-black font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-cyan-400 transition-all duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Initialize New Entry
                </a>
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 via-transparent to-transparent blur-[100px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-12">
            @if($articles->count() == 0)
                <div class="bg-white/5 border border-dashed border-white/10 rounded-[2.5rem] p-24 text-center">
                    <p class="text-slate-500 font-mono text-sm tracking-widest italic">No chronicle logs detected in current sector.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $a)
                    <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:shadow-2xl">
                        
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ $a->image }}" alt="{{ $a->title }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-transparent to-transparent"></div>
                            
                            <div class="absolute top-6 right-6 px-4 py-1.5 bg-black/60 backdrop-blur-md rounded-full text-[10px] font-mono text-cyan-400 border border-white/10">
                                {{ $a->created_at->format('d.m.y') }}
                            </div>
                        </div>

                        <div class="p-8">
                            <h3 class="text-xl font-bold text-white mb-4 line-clamp-2 italic leading-tight group-hover:text-cyan-400 transition-colors">
                                {{ $a->title }}
                            </h3>
                            
                            <div class="flex items-center gap-4 mb-8">
                                <span class="flex items-center gap-1.5 text-[10px] font-mono text-slate-500 uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Published
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3 pt-6 border-t border-white/5">
                                <a href="/admin/articles/{{ $a->id }}/edit" class="flex items-center justify-center gap-2 py-3 bg-white text-black rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-cyan-400 transition-all active:scale-95">
                                    Edit Log
                                </a>

                                <form action="/admin/articles/{{ $a->id }}" method="POST" class="w-full" onsubmit="return confirm('Initiate permanent data deletion?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex items-center justify-center py-3 bg-white/5 border border-white/10 rounded-xl text-red-500 text-[10px] font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all active:scale-95">
                                        Erase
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
</x-app-layout>