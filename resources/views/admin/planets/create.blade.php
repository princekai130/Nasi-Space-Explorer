<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-4xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Initialize_New_Record</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        Add <span class="text-[var(--text-main)]">Planet</span>
                    </h1>
                </div>
                <div class="hidden md:block">
                    <span class="text-[9px] font-mono text-cyan-500/60 uppercase tracking-[0.2em] border border-cyan-500/20 px-4 py-2 rounded-full animate-pulse">
                        Waiting_for_Input...
                    </span>
                </div>
            </div>
            <div class="absolute top-0 left-0 w-[30vw] h-full bg-cyan-500/[0.03] blur-[100px] pointer-events-none"></div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-20 relative z-10">
            <form action="/admin/planets" method="POST" class="space-y-12">
                @csrf

                <div class="group space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">01.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Identification_Name</label>
                    </div>
                    <input type="text" name="name" placeholder="Enter Planet Designation..." required
                           class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl px-8 py-5 text-lg font-bold italic tracking-tight focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:opacity-20 outline-none">
                </div>

                <div class="group space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">02.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Telemetry_Description</label>
                    </div>
                    <textarea name="description" rows="6" placeholder="Provide detailed atmospheric and orbital data..." required
                              class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2rem] px-8 py-6 text-base leading-relaxed font-light italic focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:opacity-20 outline-none resize-none"></textarea>
                </div>

                <div class="group space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-500">03.</span>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] group-focus-within:text-[var(--text-main)] transition-colors">Visual_Asset_Source_URL</label>
                    </div>
                    <div class="relative">
                        <input type="text" name="image" placeholder="https://source.space/image.jpg" required
                               class="w-full bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl px-8 py-5 text-xs font-mono tracking-wider focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition-all outline-none">
                        <div class="absolute right-6 top-1/2 -translate-y-1/2 opacity-20 text-cyan-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="pt-12 flex flex-col md:flex-row items-center justify-between gap-8 border-t border-[var(--border-color)]">
                    <a href="/admin/planets" class="text-[10px] font-black uppercase tracking-[0.5em] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all flex items-center gap-3 group">
                        <span class="group-hover:-translate-x-2 transition-transform">←</span> Discard_Entry
                    </a>
                    
                    <button type="submit" class="w-full md:w-auto px-16 py-6 bg-[var(--text-main)] text-[var(--bg-primary)] font-black uppercase tracking-[0.5em] text-[10px] rounded-full hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-2xl active:scale-95">
                        Commit_New_Record
                    </button>
                </div>
            </form>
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
    </style>
</x-app-layout>