<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-16 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-end gap-8 relative z-10">
                <div class="space-y-3">
                    <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">External_API_Sync</h4>
                    <h1 class="text-5xl md:text-6xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                        NASA <span class="text-[var(--text-main)]">Uplink</span>
                    </h1>
                </div>
                <div class="hidden md:block">
                    <span class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-widest border border-[var(--border-color)] px-4 py-2 rounded-full backdrop-blur-sm">
                        Source: NASA_Open_API
                    </span>
                </div>
            </div>
            <div class="absolute top-0 left-0 w-[30vw] h-full bg-cyan-500/[0.03] blur-[100px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-12 relative z-10">
            
            {{-- REFINED STATUS MESSAGES --}}
            @if (session('success'))
                <div class="mb-10 flex items-center gap-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/5 p-6 text-emerald-500 transition-all animate-fade-in">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/10 text-xs">✓</span>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] italic">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="mb-10 rounded-2xl border border-red-500/20 bg-red-500/5 p-8 text-red-500 transition-all animate-fade-in">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.3em]">Sync_Failure_Detected</span>
                    </div>
                    <ul class="space-y-2">
                        @if(session('error'))
                            <li class="text-[10px] font-mono uppercase tracking-tighter opacity-80">>> {{ session('error') }}</li>
                        @endif
                        @foreach ($errors->all() as $error)
                            <li class="text-[10px] font-mono uppercase tracking-tighter opacity-80">>> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[2.5rem] p-10 mb-12 shadow-sm">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="flex-1 space-y-2">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)]">Tanggal Target Koordinat</h3>
                        <form method="POST" action="/admin/apod/fetch" class="flex flex-col sm:flex-row gap-4">
                            @csrf
                            <input type="date" name="date" required
                                   class="flex-1 px-6 py-4 rounded-2xl bg-[var(--bg-primary)] border border-[var(--border-color)] text-sm font-mono tracking-widest text-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-all">
                            <button type="submit"
                                    class="px-10 py-4 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl text-[10px] font-black uppercase tracking-[0.4em] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95">
                                Tambahkan
                            </button>
                        </form>
                    </div>
                    <div class="hidden lg:block w-px h-20 bg-[var(--border-color)]"></div>
                    <div class="hidden lg:block text-right">
                        <p class="text-[8px] font-mono text-[var(--text-muted)] uppercase tracking-[0.2em] leading-relaxed">
                            Connection: Stable<br>Latency: 42ms<br>Proxy: Active
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between px-6 mb-6">
                    <h3 class="text-[10px] font-black uppercase tracking-[0.5em] opacity-40">Daftar Apod</h3>
                    <span class="text-[9px] font-mono opacity-30">{{ $apods->count() }} ENTRIES_LOGGED</span>
                </div>

                @if($apods->count() === 0)
                    <div class="py-24 border border-dashed border-[var(--border-color)] rounded-[3rem] text-center bg-[var(--bg-secondary)] opacity-50">
                        <p class="text-[10px] font-mono uppercase tracking-widest italic text-[var(--text-muted)]">Awaiting data transmission...</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($apods as $a)
                            <div class="group flex items-center justify-between p-6 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl hover:border-cyan-500/30 transition-all duration-300">
                                <div class="flex items-center gap-6">
                                    <span class="text-[10px] font-mono text-cyan-500 font-bold bg-cyan-500/5 px-3 py-1 rounded-md border border-cyan-500/10">
                                        {{ $a->date }}
                                    </span>
                                    <h4 class="text-sm font-bold uppercase tracking-tight italic text-[var(--text-main)] opacity-80 group-hover:opacity-100 transition-opacity">
                                        {{ $a->title }}
                                    </h4>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="h-1 w-12 bg-[var(--border-color)] rounded-full overflow-hidden hidden md:block">
                                        <div class="h-full bg-cyan-500 w-full opacity-20"></div>
                                    </div>
                                    <span class="text-[8px] font-mono text-[var(--text-muted)] uppercase">Status: Cached</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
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
    </style>
</x-app-layout>