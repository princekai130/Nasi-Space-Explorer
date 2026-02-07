<x-app-layout>
    <div class="min-h-screen bg-black text-white font-sans selection:bg-white selection:text-black pb-32">
        
        <div class="fixed inset-0 z-0 opacity-[0.02] pointer-events-none" 
             style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-24 overflow-hidden border-b border-white/[0.08] bg-black">
            <div class="relative z-10 max-w-7xl mx-auto px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-10">
                    <div class="space-y-4">
                        <h4 class="text-white/20 font-bold text-[10px] tracking-[0.8em] uppercase animate-fade-in">Celestial Archives</h4>
                        <h1 class="text-7xl font-black tracking-tighter uppercase italic italic-outline">
                            Space <span class="text-white">Chronicles</span>
                        </h1>
                    </div>
                    <p class="max-w-md text-white/40 text-xs md:text-sm font-light leading-relaxed tracking-wide italic border-l border-white/10 pl-8">
                        Kumpulan jurnal teknis, narasi eksplorasi, dan analisis mendalam mengenai fenomena di balik cakrawala peristiwa.
                    </p>
                </div>
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-8 py-20">
            @if($articles->count() == 0)
                <div class="flex flex-col items-center justify-center py-40 border border-dashed border-white/5 rounded-[3rem]">
                    <p class="text-white/20 italic tracking-[0.3em] font-light text-xs uppercase text-center">Archive modules are currently offline.<br>No logs detected.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                    @foreach($articles as $index => $a)
                        @php $isFeatured = $index === 0; @endphp

                        <div class="{{ $isFeatured ? 'md:col-span-12 lg:col-span-8' : 'md:col-span-6 lg:col-span-4' }} group">
                            <a href="/articles/{{ $a->id }}" class="block h-full">
                                <article class="relative h-full flex flex-col bg-white/[0.02] border border-white/[0.05] rounded-[2.5rem] overflow-hidden transition-all duration-700 hover:border-white/20 hover:bg-white/[0.04] group-hover:-translate-y-2 shadow-2xl">
                                    
                                    <div class="relative overflow-hidden {{ $isFeatured ? 'h-[450px]' : 'h-[280px]' }}">
                                        <img src="{{ $a->image }}" alt="{{ $a->title }}" 
                                             class="w-full h-full object-cover transition-all duration-[2s] group-hover:scale-105 grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100">
                                        
                                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
                                        
                                        <div class="absolute top-8 left-8">
                                            <span class="px-5 py-2 bg-black/60 backdrop-blur-md border border-white/10 text-white text-[9px] font-black uppercase tracking-[0.3em] rounded-full">
                                                Log_Entry
                                            </span>
                                        </div>
                                    </div>

                                    <div class="p-10 flex-1 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center gap-4 mb-6">
                                                <span class="text-[9px] font-mono text-white/30 uppercase tracking-widest italic">
                                                    {{ $a->created_at->format('Y.m.d') }}
                                                </span>
                                                <div class="h-px w-8 bg-white/5"></div>
                                                <span class="text-[9px] font-mono text-white/30 uppercase tracking-widest italic">
                                                    {{ ceil(strlen(strip_tags($a->content)) / 1000) }} MIN_READ
                                                </span>
                                            </div>

                                            <h3 class="{{ $isFeatured ? 'text-4xl md:text-5xl' : 'text-2xl' }} font-black text-white leading-tight tracking-tighter uppercase italic group-hover:text-cyan-400 transition-colors">
                                                {{ $a->title }}
                                            </h3>

                                            @if($isFeatured)
                                                <p class="mt-6 text-white/40 text-sm md:text-base font-light leading-relaxed line-clamp-2 max-w-2xl">
                                                    {{ Str::limit(strip_tags($a->content ?? ''), 180) }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="mt-10 flex items-center justify-between border-t border-white/5 pt-8">
                                            <span class="text-[9px] font-black uppercase tracking-[0.4em] text-white/40 group-hover:text-white transition-all group-hover:gap-4 flex items-center gap-2">
                                                Engage Reader <span class="text-cyan-500">→</span>
                                            </span>
                                            <div class="text-[9px] font-mono text-white/10 uppercase">
                                                ID: CR-{{ str_pad($a->id, 3, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </a>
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
    </style>
</x-app-layout>