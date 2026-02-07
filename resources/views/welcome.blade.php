<x-app-layout>
    <style>
        body { background-color: var(--bg-primary) !important; }
        html { scroll-behavior: smooth; }
        .min-h-screen { padding-top: 0px; }

        /* STARFIELD */
        .stars-container {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .star {
            position: absolute;
            background: var(--text-main);
            border-radius: 50%;
            opacity: 0;
            animation: twinkle var(--duration) infinite ease-in-out;
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0; transform: scale(0.5); }
            50% { opacity: var(--opacity); transform: scale(1.2); }
        }

        /* NEBULA CLOUD (Dibuat Lebih Jelas & Berwarna Sesuai Gambar) */
        .cosmic-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        /* NEBULA BACKDROP */
        .cosmic-nebula {
            position: absolute;
            inset: -20%;
            background:
                radial-gradient(circle at 30% 40%, rgba(56, 189, 248, 0.35), transparent 55%),
                radial-gradient(circle at 70% 50%, rgba(168, 85, 247, 0.25), transparent 60%),
                radial-gradient(circle at 50% 70%, rgba(34, 211, 238, 0.2), transparent 60%);
            filter: blur(120px);
            opacity: 0.8;
            transition: opacity 0.5s ease;
        }
            

        /* FIXED SATURN (Tepat di Belakang Teks) */
        .cosmic-saturn {
            position: absolute;
            top: 50%;
            left: -8%;
            transform: translateY(-50%);
            width: 70vw;
            max-width: 900px;
            opacity: 0.85;
            filter: saturate(0.9) brightness(0.9);
            transition: filter 0.5s ease, opacity 0.5s ease;
        }
        
        .cosmic-saturn img {
            width: 100%;
            height: auto;
            mask-image: linear-gradient(to right, black 45%, transparent 95%);
            -webkit-mask-image: linear-gradient(to right, black 45%, transparent 95%);
        }

        .text-outline {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
        }

        /* Glassmorphism Card Style */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .dark .glass-card { 
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Hover Effect untuk Info Cards */
        .glass-card:hover {
            background: var(--text-main);
            color: var(--bg-primary);
            transform: translateY(-5px);
            border-color: transparent;
        }
    </style>

    <div class="relative text-[var(--text-main)] font-sans overflow-x-hidden transition-colors duration-500">
        
        <div class="stars-container" id="starfield"></div>

        <div class="cosmic-backdrop">
            <div class="cosmic-nebula"></div>

            <div class="cosmic-saturn">
                <img
                    src="https://i.imgur.com/8m4Yv8q.png"
                    alt="Saturnus"
                    class="grayscale dark:grayscale-0"
                >
            </div>
        </div>

        <div class="nebula-vibrant"></div>
        
        <div class="fixed-planet-backdrop">
            <div class="relative w-full h-full animate-pulse-slow">
                <div class="absolute inset-0 bg-cyan-500/10 rounded-full blur-[140px]"></div>
                <img src="https://i.imgur.com/8m4Yv8q.png" alt="Saturn" 
                     class="w-full h-full object-contain grayscale dark:grayscale-0 opacity-80 transition-all duration-1000"
                     style="mask-image: linear-gradient(to right, black 45%, transparent 95%); -webkit-mask-image: linear-gradient(to right, black 45%, transparent 95%);">
            </div>
        </div>

        <section class="relative min-h-screen flex flex-col justify-center px-8 md:px-32 z-10">
            <div class="max-w-4xl space-y-10 mt-10">
                <div class="space-y-4">
                    <h1 class="text-7xl md:text-[10rem] font-black leading-[0.8] tracking-tighter uppercase italic transition-all drop-shadow-2xl">
                        CELESTIAL <br> <span class="text-outline">VOYAGE.</span>
                    </h1>
                </div>
                
                <p class="max-w-lg text-base md:text-xl font-light leading-relaxed text-[var(--text-muted)] tracking-wide">
                    Explore the infinite reaches of the cosmos. <br>
                    <span class="font-medium text-[var(--text-main)]">Our intelligence platform provides crystal-clear data transmission from the deep space network.</span>
                </p>

                <div class="flex items-center gap-8 pt-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-12 py-5 bg-cyan-500 text-black text-[11px] font-black uppercase tracking-[0.5em] rounded-md hover:bg-white hover:scale-105 transition-all shadow-[0_0_40px_rgba(6,182,212,0.3)]">
                            Command Unit
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-12 py-5 bg-cyan-500 text-black text-[11px] font-black uppercase tracking-[0.5em] rounded-md hover:bg-white hover:scale-105 transition-all shadow-[0_0_40px_rgba(6,182,212,0.3)]">
                            Initialize Login
                        </a>
                        <a href="{{ route('register') }}" class="text-[11px] font-bold uppercase tracking-[0.4em] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all border-b border-transparent hover:border-[var(--text-main)] pb-1">
                            Register Unit
                        </a>
                    @endauth
                </div>

                <div class="pt-24 opacity-30 flex items-center gap-4">
                    <div class="w-12 h-px bg-[var(--text-muted)]"></div>
                    <span class="text-[10px] font-mono uppercase tracking-[0.8em]">Deep Space Telemetry</span>
                </div>
            </div>
        </section>

        <section id="info" class="relative z-20 max-w-7xl mx-auto px-8 py-40">
            <div class="flex items-center gap-6 mb-16">
                <h2 class="text-4xl font-black uppercase tracking-tighter italic">Intelligence Report</h2>
                <div class="h-px flex-1 bg-[var(--border-color)]"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                
                <div class="md:col-span-8 glass-card rounded-[2.5rem] p-12 lg:p-16 flex flex-col justify-between">
                    <div>
                        <h2 class="text-5xl md:text-7xl font-black text-inherit mb-8 tracking-tighter uppercase italic leading-none">
                            Unveiling <br> Cosmic Truths.
                        </h2>
                        <p class="text-cyan-500 font-mono text-[11px] uppercase tracking-[0.6em] mb-10">Module // 01. DATA_FUSION</p>
                    </div>
                    <p class="text-inherit opacity-70 leading-relaxed text-xl font-light italic max-w-xl">
                        Aggregating live telemetry from Sector 7-G. Analyzing orbital shifts and gravitational anomalies within the outer rim.
                    </p>
                </div>

                <div class="md:col-span-4 flex flex-col gap-6">
                    <div class="flex-1 glass-card rounded-[2.5rem] p-10 flex flex-col justify-between italic">
                        <div class="w-8 h-8 rounded-full border border-current opacity-20 flex items-center justify-center">S</div>
                        <span class="text-[11px] font-black uppercase tracking-[0.5em]">Secure Link</span>
                    </div>
                    <div class="flex-1 bg-gradient-to-br from-cyan-600/30 to-purple-600/30 glass-card rounded-[2.5rem] p-10 flex flex-col justify-end">
                        <h3 class="text-3xl font-black uppercase italic leading-tight tracking-tighter">Beyond the <br> Horizon.</h3>
                    </div>
                </div>

                <div class="md:col-span-4 glass-card rounded-[2.5rem] p-10 group">
                    <h3 class="text-xl font-black uppercase italic tracking-widest mb-4">Radar NEO</h3>
                    <p class="text-sm opacity-60 leading-relaxed">Near Earth Object tracking system with real-time impact probability calculations.</p>
                </div>
                <div class="md:col-span-4 glass-card rounded-[2.5rem] p-10 group">
                    <h3 class="text-xl font-black uppercase italic tracking-widest mb-4">Chronicle Logs</h3>
                    <p class="text-sm opacity-60 leading-relaxed">Deep-dive archival data of planetary discoveries and historic space missions.</p>
                </div>
                <div class="md:col-span-4 glass-card rounded-[2.5rem] p-10 group">
                    <h3 class="text-xl font-black uppercase italic tracking-widest mb-4">3D Orbit</h3>
                    <p class="text-sm opacity-60 leading-relaxed">Interactive high-fidelity visualization of interplanetary trajectories.</p>
                </div>

            </div>
        </section>
    </div>

    <script>
        function createStars() {
            const container = document.getElementById('starfield');
            const count = 150; 
            for (let i = 0; i < count; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                const size = Math.random() * 2 + 1 + 'px';
                star.style.width = size;
                star.style.height = size;
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.setProperty('--duration', (Math.random() * 3 + 2) + 's');
                star.style.setProperty('--opacity', Math.random() * 0.7 + 0.3);
                star.style.animationDelay = Math.random() * 5 + 's';
                container.appendChild(star);
            }
        }
        createStars();
    </script>
</x-app-layout>