<x-app-layout>

<div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] relative overflow-hidden font-sans transition-colors duration-500">

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-16 space-y-32">

        @foreach($apods as $apod)

        <section class="relative grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            {{-- BACKDROP --}}
            <div class="absolute inset-0 -z-10 opacity-20 blur-[120px] pointer-events-none">
                <img src="{{ $apod->image_url }}" class="w-full h-full object-cover grayscale">
            </div>

            {{-- MEDIA --}}
            <div class="lg:col-span-7">
                <div class="relative overflow-hidden rounded-[2.5rem] border border-[var(--border-color)] shadow-2xl bg-[var(--bg-secondary)]">
                    
                    @if($apod->media_type === 'video')
                        <div class="aspect-video">
                            <iframe src="{{ $apod->image_url }}" class="w-full h-full rounded-[2.5rem]" allowfullscreen></iframe>
                        </div>
                    @else
                        <img src="{{ $apod->image_url }}" class="w-full h-auto object-cover">
                    @endif

                    <div class="absolute bottom-6 left-6">
                        <span class="text-[10px] font-mono uppercase tracking-widest">
                            {{ \Carbon\Carbon::parse($apod->date)->format('Y.m.d') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="lg:col-span-5 space-y-6">
                <h1 class="text-4xl lg:text-5xl font-black uppercase italic">
                    {{ $apod->title }}
                </h1>

                <p class="text-sm italic text-[var(--text-muted)] leading-relaxed">
                    {{ $apod->explanation }}
                </p>

                <form action="/favorites" method="POST" class="pt-6">
                @csrf
                <input type="hidden" name="title" value="{{ $apod->title }}">
                <input type="hidden" name="image_url" value="{{ $apod->image_url }}">
                <input type="hidden" name="explanation" value="{{ $apod->explanation }}">
                <input type="hidden" name="date" value="{{ $apod->date }}">
                <input type="hidden" name="media_type" value="{{ $apod->media_type }}">

                <button type="submit"
                    class="group flex items-center gap-3 px-8 py-4 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-full font-black uppercase tracking-[0.3em]
                        hover:bg-cyan-500 hover:text-black transition-all duration-500 active:scale-95 shadow-xl">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 fill-current group-hover:scale-125 transition-transform"
                        viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                                2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09
                                C13.09 3.81 14.76 3 16.5 3
                                19.58 3 22 5.42 22 8.5
                                c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>

                    <span class="text-[10px]">Simpan ke Favorit</span>
                </button>
            </form>

            </div>

        </section>

        @endforeach

        <div class="mt-20">
            {{ $apods->links() }}
        </div>

    </div>
</div>

</x-app-layout>
