<x-app-layout>
    <div class="min-h-screen bg-black text-white font-sans selection:bg-white selection:text-black pb-32">
        
        <div class="fixed inset-0 z-0 opacity-[0.02] pointer-events-none" 
             style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-20 overflow-hidden border-b border-white/[0.08] bg-black">
            <div class="relative z-10 max-w-7xl mx-auto px-8 flex flex-col md:flex-row justify-between items-end gap-10">
                <div class="space-y-4">
                    <h4 class="text-white/20 font-bold text-[10px] tracking-[0.8em] uppercase animate-fade-in">Private Archives</h4>
                    <h1 class="text-6xl md:text-7xl font-black tracking-tighter uppercase italic italic-outline leading-none">
                        Discovery <span class="text-white">Vault</span>
                    </h1>
                </div>
                
                <div class="flex items-center gap-8 bg-white/[0.03] border border-white/10 px-10 py-5 rounded-[2.5rem]">
                    <div class="text-right">
                        <p class="text-[8px] text-white/30 uppercase tracking-[0.4em] mb-1 font-bold">Encrypted_Items</p>
                        <p class="text-3xl font-black font-mono tracking-tighter">{{ $favorites->count() }}</p>
                    </div>
                    <div class="h-10 w-[1px] bg-white/10"></div>
                    <div class="text-white/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-8 py-20">
            @if($favorites->count() == 0)
                <div class="flex flex-col items-center justify-center py-48 border border-dashed border-white/5 rounded-[3.5rem] bg-white/[0.01]">
                    <p class="text-white/20 italic tracking-[0.4em] font-light text-xs uppercase text-center leading-loose">
                        Your orbital storage is currently offline.<br>No artifacts detected.
                    </p>
                    <a href="/apod" class="mt-10 px-10 py-4 bg-white text-black text-[10px] font-black uppercase tracking-[0.4em] rounded-full hover:bg-cyan-400 transition-all duration-500 shadow-xl shadow-white/5">
                        Initiate Reconnaissance
                    </a>
                </div>
            @else
                <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
                    @foreach($favorites as $fav)
                    <div class="relative group break-inside-avoid">
                        <div class="absolute -inset-px bg-white/10 rounded-[2.5rem] opacity-0 group-hover:opacity-100 blur-sm transition duration-700"></div>
                        
                        <div class="relative overflow-hidden bg-[#080808] border border-white/[0.08] rounded-[2.5rem] transition-all duration-500 group-hover:bg-[#0c0c0c] group-hover:border-white/20 group-hover:-translate-y-2">
                            
                            <div class="relative overflow-hidden">
                                <img src="{{ $fav->image_url }}" alt="{{ $fav->title }}" 
                                     class="w-full h-auto object-cover grayscale opacity-60 transition-all duration-[1.5s] group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#080808] via-transparent to-transparent opacity-90"></div>
                            </div>

                            <div class="p-10">
                                <h3 class="text-2xl font-black text-white tracking-tighter mb-4 uppercase italic leading-tight group-hover:text-cyan-400 transition-colors">
                                    {{ $fav->title }}
                                </h3>
                                <p class="text-white/40 text-sm leading-relaxed font-light line-clamp-3 italic mb-10">
                                    {{ $fav->explanation }}
                                </p>

                                <div class="flex items-center justify-between border-t border-white/5 pt-8">
                                    <span class="text-[9px] font-mono text-white/20 uppercase tracking-[0.3em]">Log_Entry: #{{ $fav->id }}</span>
                                    
                                    <form action="/favorites/{{ $fav->id }}" method="POST" onsubmit="return confirm('Initiate permanent data purge?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="group/btn relative p-3 rounded-full border border-white/5 bg-white/[0.02] text-white/20 hover:text-red-500 hover:border-red-500/50 hover:bg-red-500/10 transition-all duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        .italic-outline {
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.15);
            color: transparent;
        }
        .group:hover .italic-outline {
            -webkit-text-stroke: 1.5px rgba(255,255,255,1);
            transition: all 0.7s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1.5s ease-out forwards; }
    </style>
</x-app-layout>