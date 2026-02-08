<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-white selection:text-black transition-colors duration-500 pb-32">
        
        <div class="fixed inset-0 z-0 opacity-[0.02] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)]">
            <div class="relative z-10 max-w-5xl mx-auto px-6">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                    <div class="space-y-3">
                        <h4 class="text-[var(--text-muted)] font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Artikel</h4>
                        <h1 class="text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                            Kronik <span class="text-[var(--text-main)]">Luar Angkasa</span>
                        </h1>
                    </div>
                    <p class="max-w-xs text-[var(--text-muted)] text-xs md:text-sm font-light leading-relaxed italic border-l border-[var(--border-color)] pl-6">
                        Jurnal teknis dan narasi eksplorasi fenomena galaksi terdalam.
                    </p>
                </div>
            </div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 py-16">
            @if($articles->count() == 0)
                <div class="flex flex-col items-center justify-center py-40 border border-dashed border-[var(--border-color)] rounded-[3rem] opacity-50">
                    <p class="text-[var(--text-muted)] italic tracking-[0.3em] font-light text-xs uppercase">No active logs detected in the archive.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $index => $a)
                        @php $isFeatured = $index === 0; @endphp

                        <div class="{{ $isFeatured ? 'md:col-span-2' : 'col-span-1' }} group">
                            <a href="/articles/{{ $a->id }}" class="block h-full">
                                <article class="relative h-full flex flex-col bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:border-cyan-500/50 hover:bg-[var(--bg-primary)] hover:shadow-2xl">
                                    
                                    <div class="relative overflow-hidden {{ $isFeatured ? 'h-[350px]' : 'h-[220px]' }}">
                                        <img src="{{ $a->image }}" alt="{{ $a->title }}" 
                                             class="w-full h-full object-cover transition-all duration-[2s] group-hover:scale-105 grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100">
                                        
                                        <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-secondary)] via-transparent to-transparent opacity-90"></div>
                                        
                                        <div class="absolute top-6 left-6">
                                            <span class="px-4 py-1.5 bg-[var(--bg-primary)] border border-[var(--border-color)] text-[var(--text-main)] text-[8px] font-black uppercase tracking-[0.3em] rounded-full backdrop-blur-md">
                                                Log_Entry
                                            </span>
                                        </div>
                                    </div>

                                    <div class="p-8 flex-1 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center gap-3 mb-4">
                                                <span class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest italic">
                                                    {{ $a->created_at->format('Y.m.d') }}
                                                </span>
                                                <div class="h-px w-6 bg-[var(--border-color)]"></div>
                                                <span class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest italic">
                                                    {{ ceil(strlen(strip_tags($a->content)) / 1000) }} MIN_READ
                                                </span>
                                            </div>

                                            <h3 class="{{ $isFeatured ? 'text-3xl' : 'text-xl' }} font-black text-[var(--text-main)] leading-tight tracking-tight uppercase italic group-hover:text-cyan-500 transition-colors">
                                                {{ $a->title }}
                                            </h3>

                                            @if($isFeatured)
                                                <p class="mt-4 text-[var(--text-muted)] text-sm font-light leading-relaxed line-clamp-2 italic">
                                                    {{ Str::limit(strip_tags($a->content ?? ''), 150) }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="mt-8 flex items-center justify-between border-t border-[var(--border-color)] pt-6">
                                            <span class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-hover:text-cyan-500 transition-all flex items-center gap-2">
                                                Lihat Selengkapnya <span class="group-hover:translate-x-2 transition-transform">→</span>
                                            </span>
                                            <div class="text-[9px] font-mono opacity-20 uppercase">
                                                ID: CR-{{ $a->id }}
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
        .italic-adaptive {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
            opacity: 0.8;
        }
        .dark .italic-adaptive {
            -webkit-text-stroke: 1px rgba(255,255,255,0.2);
        }
        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
    </style>
</x-app-layout>