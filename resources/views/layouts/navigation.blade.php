<nav x-data="{ open: false }" class="bg-[var(--bg-primary)] border-b border-[var(--border-color)] sticky top-0 z-[100] backdrop-blur-xl bg-opacity-80 dark:bg-opacity-80 transition-all duration-500 selection:bg-cyan-500/30">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-20">
            
            <div class="flex items-center gap-12">
                <a href="/" class="group flex items-center gap-4 focus:outline-none">
                    <div class="relative flex items-center">
                        <div class="absolute -inset-2 border border-cyan-500/30 opacity-0 group-hover:opacity-100 rounded-full transition-all duration-700 group-hover:scale-110"></div>
                        <span class="text-lg font-black tracking-[0.6em] uppercase text-[var(--text-main)] transition-all duration-500 group-hover:tracking-[0.8em] italic">
                            Nasi
                        </span>
                    </div>
                </a>

                @auth
                <div class="hidden lg:flex items-center gap-1">
                    @php
                        $navLinks = [
                            ['url' => '/dashboard', 'label' => 'Dashboard'],
                            ['url' => '/apod', 'label' => 'APOD'],
                            ['url' => '/planets', 'label' => 'Planets'],
                            ['url' => '/solar-system', 'label' => 'Orbit 3D'],
                            ['url' => '/asteroids', 'label' => 'Asteroids'],
                            ['url' => '/articles', 'label' => 'Artikel'],
                            ['url' => '/favorites', 'label' => 'Favorit APOD'],
                            ['url' => '/asteroid-favorites', 'label' => 'Favorit Asteroid'],
                        ];
                    @endphp

                    @foreach($navLinks as $link)
                        <a href="{{ $link['url'] }}" 
                           class="px-4 py-2 text-[9px] font-black uppercase tracking-[0.4em] transition-all duration-300 {{ Request::is(trim($link['url'], '/')) ? 'text-cyan-500 border-b border-cyan-500' : 'text-[var(--text-muted)] hover:text-[var(--text-main)]' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    
                    @if(Auth::user()->role === 'admin')
                    <div x-data="{ openAdmin: false }" class="relative ml-4">
                        <button @click="openAdmin = !openAdmin" @click.outside="openAdmin = false"
                            class="flex items-center gap-2 px-4 py-1.5 text-[9px] font-black uppercase tracking-[0.4em] text-cyan-500 bg-cyan-500/5 border border-cyan-500/20 rounded-full hover:bg-cyan-500 hover:text-black transition-all duration-500">
                            Admin Root
                            <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openAdmin}" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6" /></svg>
                        </button>
                        <div x-show="openAdmin" x-transition x-cloak class="absolute left-0 mt-4 w-56 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl shadow-2xl backdrop-blur-2xl overflow-hidden z-50">
                            <div class="px-4 py-2 border-b border-[var(--border-color)] bg-[var(--bg-primary)]/50">
                                <span class="text-[8px] font-black text-cyan-500 uppercase tracking-widest">Panel Admin</span>
                            </div>
                            <a href="/admin/dashboard" class="block px-5 py-3.5 text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Dashboard Admin</a>
                            <a href="/admin/planets" class="block px-5 py-3.5 text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all"> Kelola Planet</a>
                            <a href="/admin/articles" class="block px-5 py-3.5 text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Kelola Artikel</a>
                            <a href="/admin/apod" class="block px-5 py-3.5 text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Kelola APOD</a>
                            <a href="/admin/asteroids" class="block px-5 py-3.5 text-[9px] uppercase tracking-[0.3em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Kelola Asteroid</a>
                        </div>
                    </div>
                    @endif
                </div>
                @endauth
            </div>

            <div class="hidden sm:flex items-center gap-8">
                
                <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" 
                        class="relative w-10 h-10 rounded-full border border-[var(--border-color)] text-[var(--text-muted)] hover:text-cyan-500 hover:border-cyan-500 transition-all duration-500 active:scale-90 flex items-center justify-center overflow-hidden"
                        title="Sync_Environment">
                    <template x-if="!darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 animate-fade-in" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </template>
                    <template x-if="darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 animate-fade-in" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 000 14 7 7 0 000-14z" />
                        </svg>
                    </template>
                </button>

                @auth
                    <x-dropdown align="right" width="64">
                        <x-slot name="trigger">
                            <button class="group flex items-center gap-4 focus:outline-none py-1 px-2 border border-transparent hover:border-[var(--border-color)] rounded-full transition-all duration-500">
                                <div class="flex flex-col items-end hidden md:flex">
                                    <span class="text-[8px] font-black uppercase tracking-[0.2em] text-cyan-500 italic leading-none mb-1.5">Authorized</span>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-[var(--text-main)]">
                                        {{ Auth::user()->name }}
                                    </span>
                                </div>
                                <div class="w-10 h-10 rounded-full border border-[var(--border-color)] flex items-center justify-center bg-[var(--bg-secondary)] text-[11px] font-black text-[var(--text-main)] group-hover:bg-cyan-500 group-hover:text-black group-hover:border-cyan-500 transition-all duration-500 shadow-sm">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-2xl overflow-hidden py-2 shadow-2xl backdrop-blur-2xl">
                                <div class="px-5 py-3 border-b border-[var(--border-color)] mb-1">
                                    <p class="text-[8px] font-black text-[var(--text-muted)] uppercase tracking-widest">Personnel_Identity</p>
                                    <p class="text-[11px] font-bold text-[var(--text-main)] truncate italic">{{ Auth::user()->email }}</p>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')" class="text-[10px] uppercase tracking-[0.2em] text-[var(--text-muted)] hover:text-cyan-500 hover:bg-[var(--bg-primary)] transition-all px-5 py-3">
                                    Akun Saya
                                </x-dropdown-link>
                                <div class="h-px bg-[var(--border-color)] mx-4 my-1 opacity-50"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" class="text-[10px] uppercase tracking-[0.2em] text-red-500 hover:text-white hover:bg-red-500 transition-all px-5 py-3"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        Keluar
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-8">
                        <a href="{{ route('login') }}" class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] hover:text-cyan-500 transition-all">Login</a>
                        <a href="{{ route('register') }}" class="px-7 py-2.5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-full text-[9px] font-black uppercase tracking-[0.4em] hover:bg-cyan-500 hover:text-black transition-all shadow-lg active:scale-95">Register</a>
                    </div>
                @endauth
            </div>

            <div class="flex items-center lg:hidden gap-5">
                <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" class="text-[var(--text-muted)] hover:text-cyan-500 transition-colors">
                    <template x-if="!darkMode"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg></template>
                    <template x-if="darkMode"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 000 14 7 7 0 000-14z" /></svg></template>
                </button>
                <button @click="open = ! open" class="text-[var(--text-main)] transition-transform" :class="{'rotate-90': open}">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" d="M4 8h16M4 16h12" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-transition x-cloak class="lg:hidden bg-[var(--bg-secondary)] border-t border-[var(--border-color)] pb-12 px-8 transition-colors duration-500 shadow-inner">
        <div class="flex flex-col gap-6 pt-10">
            @auth
                @foreach($navLinks as $link)
                    <a href="{{ $link['url'] }}" class="text-[11px] font-black uppercase tracking-[0.4em] {{ Request::is(trim($link['url'], '/')) ? 'text-cyan-500' : 'text-[var(--text-muted)]' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <div class="h-px bg-[var(--border-color)] my-2"></div>
                <a href="{{ route('profile.edit') }}" class="text-[11px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)]">Profile</a>
            @else
                <a href="{{ route('login') }}" class="text-[11px] font-black uppercase tracking-[0.4em] text-[var(--text-main)]">Login</a>
                <a href="{{ route('register') }}" class="text-[11px] font-black uppercase tracking-[0.4em] text-cyan-500">Register</a>
            @endauth
        </div>
    </div>
</nav>