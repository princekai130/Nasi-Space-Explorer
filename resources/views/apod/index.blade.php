<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] relative overflow-hidden font-sans transition-colors duration-500">
        
        <div class="absolute inset-0 z-0 opacity-20 dark:opacity-30 scale-110 blur-[120px] pointer-events-none transition-opacity">
            <img src="{{ $apod['url'] }}" class="w-full h-full object-cover grayscale">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-12 lg:py-24">
            <div class="flex flex-col lg:flex-row gap-16 items-start">
                
                <div class="w-full lg:w-3/5 group">
                    <div class="relative overflow-hidden rounded-[2.5rem] border border-[var(--border-color)] shadow-2xl bg-[var(--bg-secondary)] transition-all duration-700 group-hover:border-cyan-500/50">
                        @if(isset($apod['media_type']) && $apod['media_type'] == 'video')
                            <div class="aspect-video w-full">
                                <iframe src="{{ $apod['url'] }}" class="w-full h-full rounded-[2.5rem]" frameborder="0" allowfullscreen></iframe>
                            </div>
                        @else
                            <img src="{{ $apod['url'] }}" alt="{{ $apod['title'] }}" 
                                 class="w-full h-auto object-cover transition-transform duration-[2s] group-hover:scale-105">
                        @endif
                        
                        <div class="absolute bottom-6 left-6 flex items-center gap-3">
                            <div class="bg-[var(--bg-primary)] bg-opacity-60 backdrop-blur-md px-4 py-2 rounded-full border border-[var(--border-color)] flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-cyan-500 animate-pulse"></div>
                                <span class="text-[10px] font-mono tracking-[0.1em] text-[var(--text-main)] opacity-80 uppercase">
                                    Capture_Date: {{ \Carbon\Carbon::parse($apod['date'])->format('Y.m.d') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-2/5 space-y-10">
                    <div class="space-y-4">
                        <h4 class="text-[var(--text-muted)] font-bold text-[11px] tracking-[0.6em] uppercase">Archive // APOD</h4>
                        <h1 class="text-5xl lg:text-6xl font-black leading-[0.9] tracking-tighter uppercase italic italic-adaptive transition-colors">
                            {{ $apod['title'] }}
                        </h1>
                    </div>

                    <div x-data="{ expanded: false }" class="relative group">
                        <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] p-10 rounded-[2.5rem] transition-all group-hover:border-[var(--text-muted)]">
                            <div class="relative z-10">
                                <p class="text-[var(--text-muted)] leading-relaxed text-sm md:text-base font-light italic">
                                    <span x-show="!expanded">"{{ Str::limit($apod['explanation'], 350) }}"</span>
                                    <span x-show="expanded" x-cloak class="block animate-in fade-in slide-in-from-top-2">"{{ $apod['explanation'] }}"</span>
                                </p>
                                
                                @if(strlen($apod['explanation']) > 350)
                                    <button @click="expanded = !expanded" 
                                            class="text-[var(--text-main)] font-black text-[10px] uppercase tracking-[0.3em] mt-6 border-b border-[var(--border-color)] pb-1 hover:text-cyan-500 hover:border-cyan-500 transition-all">
                                        <span x-show="!expanded">Decrypt Full Log</span>
                                        <span x-show="expanded">Compress Log</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <form action="/favorites" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="title" value="{{ $apod['title'] }}">
                            <input type="hidden" name="image_url" value="{{ $apod['url'] }}">
                            <input type="hidden" name="explanation" value="{{ $apod['explanation'] }}">
                            
                            <button type="submit" class="w-full group relative flex items-center justify-center gap-3 bg-[var(--text-main)] text-[var(--bg-primary)] font-black py-5 rounded-full overflow-hidden hover:bg-cyan-500 transition-all duration-500 active:scale-95 shadow-xl">
                                <span class="relative z-10 text-[11px] uppercase tracking-[0.4em]">Vault Discovery</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 fill-current group-hover:scale-125 transition-transform" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            </button>
                        </form>
                        
                        <a href="{{ $apod['hdurl'] ?? $apod['url'] }}" target="_blank" 
                           class="p-5 bg-[var(--bg-secondary)] border border-[var(--border-color)] text-[var(--text-muted)] rounded-full hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all active:scale-90 shadow-lg" title="View Master File">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-8 pt-8 border-t border-[var(--border-color)]">
                        <div class="space-y-1">
                            <p class="text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)]">Source_Node</p>
                            <p class="text-[11px] font-mono text-[var(--text-main)] opacity-80 uppercase tracking-widest">NASA_STSCI_API</p>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)]">Copyright_Owner</p>
                            <p class="text-[11px] font-mono text-[var(--text-main)] opacity-80 uppercase truncate">
                                {{ Str::limit($apod['copyright'] ?? 'PUBLIC_DOMAIN', 20) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
        
        .italic-adaptive {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
        }
        
        .dark .italic-adaptive {
            -webkit-text-stroke: 1px rgba(255,255,255,0.15);
        }

        .group:hover .italic-adaptive {
            color: var(--text-main);
            -webkit-text-stroke: 0px;
        }
    </style>
</x-app-layout>