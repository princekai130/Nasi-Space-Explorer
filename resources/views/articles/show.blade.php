<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-white selection:text-black pb-32 transition-colors duration-500">
        
        <div class="fixed inset-0 z-0 opacity-[0.02] dark:opacity-[0.05] pointer-events-none" 
             style="background-image: radial-gradient(var(--text-main) 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="fixed top-[80px] left-0 w-full h-[2px] bg-[var(--border-color)] z-50">
            <div id="readProgress" class="h-full bg-cyan-500 transition-all duration-200 w-0 shadow-[0_0_10px_rgba(6,182,212,0.5)]"></div>
        </div>

        <article class="relative z-10">
            <div class="relative w-full h-[60vh] md:h-[75vh] overflow-hidden border-b border-[var(--border-color)]">
                <img src="{{ $article->image }}" alt="{{ $article->title }}" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[var(--bg-primary)] via-transparent to-transparent opacity-90"></div>
                
                <div class="absolute bottom-0 left-0 w-full pb-20">
                    <div class="max-w-4xl mx-auto px-8">
                        <div class="flex items-center gap-4 mb-6">
                            <span class="px-4 py-1.5 bg-[var(--text-main)] text-[var(--bg-primary)] text-[9px] font-black uppercase tracking-[0.3em] rounded-full shadow-lg">
                                Chronicle_Log
                            </span>
                            <div class="h-px w-12 bg-[var(--border-color)]"></div>
                            <span class="text-[10px] font-mono text-[var(--text-muted)] uppercase tracking-widest italic">
                                Published: {{ $article->created_at->format('Y.m.d') }}
                            </span>
                        </div>
                        <h1 class="text-5xl md:text-8xl font-black tracking-tighter uppercase italic leading-none drop-shadow-sm">
                            {{ $article->title }}
                        </h1>
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto px-8 py-20">
                <div class="flex flex-wrap items-center justify-between gap-8 mb-20 pb-10 border-b border-[var(--border-color)]">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl border border-[var(--border-color)] flex items-center justify-center bg-[var(--bg-secondary)] text-[11px] font-bold text-cyan-500">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="space-y-1">
                            <p class="text-[8px] uppercase tracking-[0.3em] text-[var(--text-muted)]">Authorized_By</p>
                            <p class="text-xs font-bold uppercase tracking-widest opacity-80">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-12">
                        <div class="space-y-1">
                            <p class="text-[8px] uppercase tracking-[0.3em] text-[var(--text-muted)]">Data_Depth</p>
                            <p class="text-xs font-mono opacity-80 uppercase">{{ ceil(strlen(strip_tags($article->content)) / 1000) }} KB_LOG</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[8px] uppercase tracking-[0.3em] text-[var(--text-muted)]">Sector_Ref</p>
                            <p class="text-xs font-mono opacity-80 uppercase">ALPHA-{{ $article->id }}</p>
                        </div>
                    </div>
                </div>

                <div class="prose prose-lg max-w-none transition-colors duration-500">
                    <div class="text-[var(--text-main)] opacity-80 leading-[2] font-light space-y-10 text-lg md:text-xl italic">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </div>

                <div class="mt-32 flex flex-col md:flex-row items-center justify-between gap-10 pt-12 border-t border-[var(--border-color)]">
                    <a href="/articles" class="group flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all">
                        <span class="transition-transform group-hover:-translate-x-2">←</span> Return to Archives
                    </a>
                    
                    <button onclick="window.print()" class="px-10 py-4 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-xl text-[9px] font-black uppercase tracking-[0.4em] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all active:scale-95 shadow-sm">
                        Request_Physical_Log
                    </button>
                </div>
            </div>
        </article>
    </div>

    <script>
        // Progress bar logic
        window.addEventListener('scroll', () => {
            const scrollable = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = window.scrollY;
            const progress = (scrolled / scrollable) * 100;
            document.getElementById('readProgress').style.width = `${progress}%`;
        });
    </script>

    <style>
        /* Tipografi Khusus Reading Experience */
        .prose p {
            margin-bottom: 2.5rem;
            letter-spacing: 0.015em;
        }

        /* Responsive Headlines inside content */
        .prose h2 {
            color: var(--text-main);
            font-weight: 900;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -0.02em;
            margin-top: 5rem;
            margin-bottom: 2rem;
            font-size: 2.5rem;
        }
    </style>
</x-app-layout>