<x-app-layout>

    @if(session('success'))
    <div 
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        x-transition
        class="fixed top-8 right-8 z-50 bg-cyan-500 text-black px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M5 13l4 4L19 7" />
        </svg>

        <span class="text-xs font-black uppercase tracking-widest">
            {{ session('success') }}
        </span>
    </div>
    @endif

    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] relative overflow-hidden font-sans transition-colors duration-500">
        
        <div class="relative pt-20 pb-10 text-center z-10">
            <h4 class="text-[10px] font-black uppercase tracking-[0.8em] text-cyan-500 mb-4 animate-fade-in">Visual_Cosmos_Log</h4>
            <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive transition-all">
                Arsip <span class="text-[var(--text-main)]">Celestial</span>
            </h1>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-8 py-16 space-y-48">

            @foreach($apods as $apod)
            <section class="relative grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">

                {{-- BACKDROP BLUR: Memberikan efek kedalaman berdasarkan warna gambar --}}
                <div class="absolute inset-0 -z-10 opacity-30 blur-[150px] pointer-events-none scale-110">
                    <img src="{{ $apod->image_url }}" class="w-full h-full object-cover grayscale">
                </div>

                {{-- MEDIA SECTOR --}}
                <div class="lg:col-span-7 group">
                    <div class="relative overflow-hidden rounded-[3rem] border border-[var(--border-color)] shadow-2xl bg-[var(--bg-secondary)] transition-all duration-700 group-hover:border-cyan-500/50 group-hover:shadow-cyan-500/10">
                        
                        @if($apod->media_type === 'video')
                            <div class="aspect-video">
                                <iframe src="{{ $apod->image_url }}" class="w-full h-full" allowfullscreen></iframe>
                            </div>
                        @else
                            <img src="{{ $apod->image_url }}" alt="{{ $apod->title }}" 
                                 class="w-full h-auto object-cover transition-transform duration-[3s] group-hover:scale-105">
                        @endif

                        <div class="absolute bottom-8 left-8">
                            <span class="px-5 py-2 bg-[var(--bg-primary)]/80 backdrop-blur-md border border-[var(--border-color)] text-[10px] font-mono font-bold text-cyan-500 uppercase tracking-[0.3em] rounded-full shadow-lg">
                                Transmisi: {{ \Carbon\Carbon::parse($apod->date)->format('d.m.Y') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- CONTENT SECTOR --}}
                <div class="lg:col-span-5 space-y-8">
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="h-px w-12 bg-cyan-500"></div>
                            <span class="text-[9px] font-black uppercase tracking-[0.4em] text-cyan-500">Data_Identifikasi</span>
                        </div>
                        <h2 class="text-4xl lg:text-5xl font-black uppercase italic tracking-tighter leading-[0.9] text-[var(--text-main)]">
                            {{ $apod->title }}
                        </h2>
                    </div>

                    <div class="relative">
                        <div class="absolute -left-6 top-0 bottom-0 w-px bg-gradient-to-b from-cyan-500/50 via-transparent to-transparent"></div>
                        <p class="text-sm md:text-base italic text-[var(--text-muted)] leading-relaxed font-light">
                            {{ $apod->explanation }}
                        </p>
                    </div>

                    {{-- Action Form --}}
                    <form action="/favorites/json" method="POST" class="pt-8">
                        @csrf
                        <input type="hidden" name="title" value="{{ $apod->title }}">
                        <input type="hidden" name="image_url" value="{{ $apod->image_url }}">
                        <input type="hidden" name="explanation" value="{{ $apod->explanation }}">
                        <input type="hidden" name="date" value="{{ $apod->date }}">
                        <input type="hidden" name="media_type" value="{{ $apod->media_type }}">

                        <button type="submit"
                            class="group flex items-center gap-4 px-10 py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-full font-black uppercase tracking-[0.4em]
                                hover:bg-cyan-500 hover:text-black transition-all duration-500 active:scale-95 shadow-2xl group">
                            
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 fill-current transition-transform group-hover:scale-125 group-hover:rotate-12"
                                viewBox="0 0 24 24">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09 C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5 c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            </svg>

                            <span class="text-[10px]">Arsipkan Objek</span>
                        </button>
                    </form>
                </div>

            </section>
            @endforeach

            <div class="mt-32 pt-20 border-t border-[var(--border-color)]">
                <div class="custom-pagination">
                    {{ $apods->links() }}
                </div>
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
        
        /* Styling khusus pagination agar selaras */
        .custom-pagination nav {
            display: flex;
            justify-content: center;
        }
        .custom-pagination span, .custom-pagination a {
            font-family: ui-monospace, monospace;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }
    </style>
</x-app-layout>