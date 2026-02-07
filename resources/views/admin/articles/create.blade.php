<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3 text-center md:text-left">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Automatic_Data_Synthesis</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Add <span class="text-[var(--text-main)]">Article</span>
                    </h1>
                </div>
                <div class="hidden md:block">
                    <span class="text-[9px] font-mono text-cyan-500/60 uppercase tracking-[0.2em] border border-cyan-500/20 px-4 py-2 rounded-full animate-pulse">
                        Uplinking_to_Archive...
                    </span>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-[35vw] h-full bg-blue-500/[0.03] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-12 relative z-10">
            
            {{-- REFINED STATUS MESSAGES --}}
            @if (session('success'))
                <div class="mb-10 flex items-center gap-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/5 p-6 text-emerald-500 transition-all animate-fade-in">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/10 text-xs">✓</span>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] italic">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-10 rounded-2xl border border-red-500/20 bg-red-500/5 p-8 text-red-500 transition-all animate-fade-in">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Critical_Error_Detected</span>
                    </div>
                    <ul class="space-y-2">
                        @foreach ($errors->all() as $error)
                            <li class="text-[10px] font-mono uppercase tracking-tighter opacity-80">>> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- MAIN COMMAND FORM --}}
            <form action="/admin/articles" method="POST" class="space-y-12">
                @csrf

                <div class="group space-y-6">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">01.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Target_Subject_Topic</label>
                    </div>
                    
                    <div class="relative">
                        <input type="text" name="topic" required placeholder="Ex: Sagittarius A*"
                               class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl px-8 py-6 text-2xl font-black italic tracking-tighter uppercase focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:opacity-10 outline-none">
                    </div>
                </div>

                <div class="group space-y-6">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">02.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Intel_Category_Classification</label>
                    </div>
                    
                    <div class="relative">
                        <select name="category" required
                                class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl px-8 py-6 text-sm font-bold uppercase tracking-[0.2em] appearance-none focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all outline-none cursor-pointer">
                            <option value="planet">Planet</option>
                            <option value="blackhole">Black Hole</option>
                            <option value="nebula">Nebula</option>
                            <option value="galaxy">Galaxy</option>
                            <option value="asteroid">Asteroid</option>
                            <option value="concept">Konsep Astronomi</option>
                        </select>
                        <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none opacity-40">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                    
                    <p class="text-[9px] text-[var(--text-muted)] font-light italic leading-relaxed pl-2">
                        Pilih klasifikasi subjek untuk membantu modul AI menghasilkan narasi teknis yang lebih akurat.
                    </p>
                </div>

                <div class="pt-12 flex flex-col md:flex-row items-center justify-between gap-8 border-t border-[var(--border-color)]">
                    <a href="/admin/articles" class="text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all flex items-center gap-3 group">
                        <span class="group-hover:-translate-x-2 transition-transform">←</span> Discard_Request
                    </a>
                    
                    <button type="submit" class="w-full md:w-auto px-16 py-6 bg-[var(--text-main)] text-[var(--bg-primary)] font-black uppercase tracking-[0.5em] text-[10px] rounded-full hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-2xl active:scale-95 group">
                        <span class="flex items-center gap-3">
                            Initiate_Synthesis
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Desain Dropdown Option agar tidak norak */
        select option {
            background-color: var(--bg-secondary);
            color: var(--text-main);
            text-transform: uppercase;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }

        .italic-adaptive {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
            opacity: 0.8;
        }
        .dark .italic-adaptive {
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.2);
        }
    </style>
</x-app-layout>