<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Nasi') }} — Celestial Intelligence</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --bg-primary: #ffffff;
                --bg-secondary: #f8f9fa;
                --text-main: #000000;
                --text-muted: rgba(0, 0, 0, 0.6);
                --border-color: rgba(0, 0, 0, 0.1);
                --scrollbar-thumb: rgba(0, 0, 0, 0.2);
            }

            .dark {
                --bg-primary: #000000;
                --bg-secondary: #050505;
                --text-main: #ffffff;
                --text-muted: rgba(255, 255, 255, 0.4);
                --border-color: rgba(255, 255, 255, 0.1);
                --scrollbar-thumb: rgba(255, 255, 255, 0.1);
            }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: var(--bg-primary);
                color: var(--text-main);
                transition: background-color 0.5s ease, color 0.5s ease;
            }

            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: var(--bg-primary); }
            ::-webkit-scrollbar-thumb { 
                background: var(--scrollbar-thumb); 
                border-radius: 20px;
            }

            .bg-grain {
                position: fixed;
                inset: 0;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
                opacity: 0.03;
                pointer-events: none;
                z-index: 999;
            }

            [x-cloak] { display: none !important; }

            .page-enter {
                animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>

        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="antialiased overflow-x-hidden transition-colors duration-500 shadow-inner">
        <div class="bg-grain"></div>

        <div class="min-h-screen relative flex flex-col">
            <div class="relative z-[100]">
                @include('layouts.navigation')
            </div>

            @isset($header)
                <header class="relative z-10 py-10 border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
                    <div class="max-w-7xl mx-auto px-6 lg:px-8">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="h-8 w-[1px] bg-[var(--text-muted)] opacity-20"></div>
                                <div class="text-[10px] font-bold uppercase tracking-[0.5em] text-[var(--text-muted)]">
                                    {{ $header }}
                                </div>
                            </div>
                            
                            <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" 
                                    class="p-2 rounded-full border border-[var(--border-color)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all duration-500">
                                <template x-if="!darkMode">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                    </svg>
                                </template>
                                <template x-if="darkMode">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 000 14 7 7 0 000-14z" />
                                    </svg>
                                </template>
                            </button>
                        </div>
                    </div>
                </header>
            @endisset

            <main class="relative z-10 flex-grow page-enter">
                {{ $slot }}
            </main>

            <footer class="relative z-10 pt-24 pb-12 border-t border-[var(--border-color)] mt-32 bg-[var(--bg-primary)] transition-all duration-500">
                <div class="max-w-7xl mx-auto px-8">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-16 mb-20">
                        <div class="md:col-span-4 space-y-6">
                            <h2 class="text-2xl font-black uppercase tracking-[0.4em] italic">Nasi</h2>
                            <p class="text-xs text-[var(--text-muted)] leading-relaxed max-w-xs italic">
                                Navigasi intelijen untuk eksplorasi data celestial. Dirancang untuk presisi, kecepatan, dan kedalaman pengetahuan galaksi.
                            </p>
                        </div>

                        <div class="md:col-span-8 grid grid-cols-2 md:grid-cols-4 gap-8">
                            <div class="space-y-4">
                                <h4 class="text-[9px] font-black uppercase tracking-[0.3em] text-[var(--text-main)]">Modules</h4>
                                <ul class="space-y-2 text-[10px] text-[var(--text-muted)] uppercase tracking-wider">
                                    <li><a href="/apod" class="hover:text-[var(--text-main)] transition-colors">APOD_ARCHIVE</a></li>
                                    <li><a href="/planets" class="hover:text-[var(--text-main)] transition-colors">PLANET_LOGS</a></li>
                                    <li><a href="/asteroids" class="hover:text-[var(--text-main)] transition-colors">RADAR_NEO</a></li>
                                </ul>
                            </div>
                            <div class="space-y-4">
                                <h4 class="text-[9px] font-black uppercase tracking-[0.3em] text-[var(--text-main)]">Terminal</h4>
                                <ul class="space-y-2 text-[10px] text-[var(--text-muted)] uppercase tracking-wider">
                                    <li><a href="/dashboard" class="hover:text-[var(--text-main)] transition-colors">Dashboard</a></li>
                                    <li><a href="/favorites" class="hover:text-[var(--text-main)] transition-colors">VAULT</a></li>
                                    <li><a href="/profile" class="hover:text-[var(--text-main)] transition-colors">IDENTITY</a></li>
                                </ul>
                            </div>
                            <div class="space-y-4 col-span-2">
                                <h4 class="text-[9px] font-black uppercase tracking-[0.3em] text-[var(--text-main)]">Network_Status</h4>
                                <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl p-4 flex items-center gap-4">
                                    <div class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-500"></span>
                                    </div>
                                    <p class="text-[9px] font-mono text-[var(--text-muted)] uppercase tracking-tighter">
                                        All Systems: Operational // Local_Node: 02-B
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10 border-t border-[var(--border-color)] flex flex-col md:flex-row justify-between items-center gap-8 opacity-60 group">
                        <div class="flex flex-wrap justify-center md:justify-start gap-12 text-[9px] font-mono uppercase tracking-[0.2em] text-[var(--text-muted)]">
                            <div class="flex flex-col gap-1">
                                <span class="text-[8px] opacity-40">System_Engine</span>
                                <span class="text-[var(--text-main)]">v4.0.0-PRO_NASI</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-[8px] opacity-40">Region_Index</span>
                                <span class="text-[var(--text-main)]">Bandung / West Java</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-[8px] opacity-40">Chronos_Time</span>
                                <span class="text-[var(--text-main)]" id="global-clock">00:00:00 UTC</span>
                            </div>
                        </div>
                        <div class="text-[9px] font-bold uppercase tracking-[0.4em] text-[var(--text-main)]">
                            &copy; 2026 — NASI CELESTIAL INTERFACE
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <script>
            function updateGlobalClock() {
                const now = new Date();
                const time = now.toISOString().split('T')[1].split('.')[0] + ' UTC';
                const el = document.getElementById('global-clock');
                if(el) el.innerText = time;
            }
            setInterval(updateGlobalClock, 1000);
            updateGlobalClock();
        </script>

        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
        [x-cloak] { display: none !important; }
        </style>

        <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('planetSearch', (planets) => ({
                search: '',
                planets,
                filteredPlanets() {
                    const q = this.search.toLowerCase()
                    return this.planets.filter(p =>
                        p.name.toLowerCase().includes(q) ||
                        (p.english_name && p.english_name.toLowerCase().includes(q))
                    )
                }
            }))
        })
        </script>

        <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('asteroidSearch', (asteroids) => ({
                search: '',
                asteroids,
                filteredAsteroids() {
                    const q = this.search.toLowerCase()
                    return this.asteroids.filter(a =>
                        a.name.toLowerCase().includes(q)
                    )
                }
            }))
        })
        </script>
    </body>
</html>