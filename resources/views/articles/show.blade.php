<x-app-layout>
    <div class="min-h-screen bg-black text-white font-sans selection:bg-white selection:text-black pb-32">
        
        <div class="fixed inset-0 z-0 opacity-[0.02] pointer-events-none" 
             style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 50px 50px;">
        </div>

        <div class="fixed top-[80px] left-0 w-full h-[1px] bg-white/5 z-50">
            <div id="readProgress" class="h-full bg-white transition-all duration-200 w-0"></div>
        </div>

        <article class="relative z-10">
            <div class="relative w-full h-[60vh] md:h-[75vh] overflow-hidden border-b border-white/10">
                <img src="{{ $article->image }}" alt="{{ $article->title }}" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
                
                <div class="absolute bottom-0 left-0 w-full pb-20">
                    <div class="max-w-4xl mx-auto px-8">
                        <div class="flex items-center gap-4 mb-6">
                            <span class="px-4 py-1.5 bg-white text-black text-[9px] font-black uppercase tracking-[0.3em] rounded-full">
                                Chronicle_Log
                            </span>
                            <div class="h-px w-12 bg-white/20"></div>
                            <span class="text-[10px] font-mono text-white/60 uppercase tracking-widest italic">
                                Published: {{ $article->created_at->format('Y.m.d') }}
                            </span>
                        </div>
                        <h1 class="text-5xl md:text-8xl font-black tracking-tighter uppercase italic leading-none">
                            {{ $article->title }}
                        </h1>
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto px-8 py-20">
                <div class="flex flex-wrap items-center justify-between gap-8 mb-20 pb-10 border-b border-white/5">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center bg-white/[0.05] text-[10px] font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="space-y-1">
                            <p class="text-[8px] uppercase tracking-[0.3em] text-white/20">Authorized_By</p>
                            <p class="text-xs font-bold uppercase tracking-widest text-white/80">Command_Personnel</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-12">
                        <div class="space-y-1">
                            <p class="text-[8px] uppercase tracking-[0.3em] text-white/20">Data_Depth</p>
                            <p class="text-xs font-mono text-white/80">{{ ceil(strlen(strip_tags($article->content)) / 1000) }} KB_LOG</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[8px] uppercase tracking-[0.3em] text-white/20">Sector_Reference</p>
                            <p class="text-xs font-mono text-white/80">ALPHA-{{ $article->id }}</p>
                        </div>
                    </div>
                </div>

                <div class="prose prose-invert prose-lg max-w-none">
                    <div class="text-white/70 leading-[1.8] font-light space-y-8 text-lg md:text-xl selection:bg-white selection:text-black">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </div>

                <div class="mt-32 flex flex-col md:flex-row items-center justify-between gap-10 pt-12 border-t border-white/10">
                    <a href="/articles" class="group flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.5em] text-white/40 hover:text-white transition-all">
                        <span class="transition-transform group-hover:-translate-x-2">←</span> Return to Archives
                    </a>
                    
                    <button onclick="window.print()" class="px-8 py-4 bg-white/[0.03] border border-white/10 rounded-full text-[9px] font-black uppercase tracking-[0.4em] hover:bg-white hover:text-black transition-all">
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
        /* Tipografi Khusus Konten */
        .prose p {
            margin-bottom: 2rem;
            letter-spacing: 0.01em;
        }
        
        /* Italic Outline Style for Headings if any inside content */
        .prose h2, .prose h3 {
            font-weight: 900;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -0.05em;
            margin-top: 4rem;
            margin-bottom: 1.5rem;
        }
    </style>
</x-app-layout>