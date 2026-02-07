<nav x-data="{ open: false }" class="bg-[var(--bg-primary)] border-b border-[var(--border-color)] sticky top-0 z-[100] backdrop-blur-md bg-opacity-95 shadow-2xl transition-colors duration-500">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-20">
            
            <div class="flex items-center gap-16">
                <a href="/" class="group flex items-center gap-4 focus:outline-none">
                    <div class="relative flex items-center">
                        <div class="absolute -inset-2 border border-[var(--text-muted)] opacity-20 rounded-full group-hover:opacity-40 transition-all duration-700"></div>
                        <span class="text-xl font-black tracking-[0.5em] uppercase text-[var(--text-main)] transition-all duration-500 group-hover:tracking-[0.7em]">
                            Nasi
                        </span>
                    </div>
                </a>

                @auth
                <div class="hidden lg:flex items-center gap-2">
                    @php
                        $navLinks = [
                            ['url' => '/dashboard', 'label' => 'Dashboard'],
                            ['url' => '/apod', 'label' => 'APOD'],
                            ['url' => '/planets', 'label' => 'Planets'],
                            ['url' => '/solar-system', 'label' => 'Solar 3D'],
                            ['url' => '/asteroids', 'label' => 'Radar'],
                            ['url' => '/articles', 'label' => 'Logs'],
                            ['url' => '/favorites', 'label' => 'Vault'],
                            ['url' => '/asteroid-favorites', 'label' => 'Asteroid Vault'],
                        ];
                    @endphp

                    @foreach($navLinks as $link)
                        <a href="{{ $link['url'] }}" 
                           class="px-4 py-2 text-[10px] font-bold uppercase tracking-[0.3em] transition-all duration-300 {{ Request::is(trim($link['url'], '/')) ? 'text-[var(--text-main)] border-b-2 border-[var(--text-main)]' : 'text-[var(--text-muted)] hover:text-[var(--text-main)]' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    
                    @if(Auth::user()->role === 'admin')
                    <div x-data="{ openAdmin: false }" class="relative ml-4">
                        <button @click="openAdmin = !openAdmin" @click.outside="openAdmin = false"
                            class="flex items-center gap-2 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.3em] text-cyan-500 hover:text-cyan-400 transition-all">
                            Admin
                            <svg class="w-3 h-3 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6" /></svg>
                        </button>
                        <div x-show="openAdmin" x-transition x-cloak class="absolute right-0 mt-3 w-48 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-xl shadow-2xl overflow-hidden z-50">
                            <a href="/admin/dashboard" class="block px-4 py-3 text-[10px] uppercase tracking-[0.2em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Dashboard</a>
                            <a href="/admin/planets" class="block px-4 py-3 text-[10px] uppercase tracking-[0.2em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Planets</a>
                            <a href="/admin/articles" class="block px-4 py-3 text-[10px] uppercase tracking-[0.2em] text-[var(--text-muted)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Articles</a>
                        </div>
                    </div>
                    @endif
                </div>
                @endauth
            </div>

            <div class="hidden sm:flex items-center gap-6">
                
                <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" 
                        class="p-2.5 rounded-xl border border-[var(--border-color)] text-[var(--text-muted)] hover:text-[var(--text-main)] hover:border-[var(--text-main)] transition-all duration-300 active:scale-90"
                        title="Toggle System Theme">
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

                <div class="h-8 w-[1px] bg-[var(--border-color)]"></div>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="group flex items-center gap-4 focus:outline-none py-1">
                                <div class="flex flex-col items-end">
                                    <span class="text-[8px] font-bold uppercase tracking-[0.1em] text-[var(--text-muted)] italic leading-none mb-1">Authorized</span>
                                    <span class="text-[11px] font-bold uppercase tracking-widest text-[var(--text-main)] group-hover:text-cyan-500 transition-colors">
                                        {{ Auth::user()->name }}
                                    </span>
                                </div>
                                <div class="w-10 h-10 rounded-full border border-[var(--border-color)] flex items-center justify-center bg-[var(--bg-secondary)] text-[11px] font-bold text-[var(--text-main)] group-hover:border-cyan-500 transition-all">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-lg overflow-hidden py-1 shadow-2xl">
                                <x-dropdown-link :href="route('profile.edit')" class="text-[10px] uppercase tracking-[0.1em] text-[var(--text-muted)] hover:text-[var(--text-main)] hover:bg-[var(--bg-primary)] transition-all">
                                    {{ __('Identity') }}
                                </x-dropdown-link>
                                <div class="h-[1px] bg-[var(--border-color)] my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" class="text-[10px] uppercase tracking-[0.1em] text-red-500 hover:text-red-400 hover:bg-red-500/10 transition-all"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Terminate') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-8">
                        <a href="{{ route('login') }}" class="text-[10px] font-bold uppercase tracking-[0.3em] text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all">Login</a>
                        <a href="{{ route('register') }}" class="px-6 py-2 border border-[var(--border-color)] rounded-full text-[10px] font-bold uppercase tracking-[0.3em] text-[var(--text-main)] hover:bg-[var(--text-main)] hover:text-[var(--bg-primary)] transition-all">Register</a>
                    </div>
                @endauth
            </div>

            <div class="flex items-center lg:hidden gap-4">
                <button @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" class="text-[var(--text-muted)]">
                    <template x-if="!darkMode"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg></template>
                    <template x-if="darkMode"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 000 14 7 7 0 000-14z" /></svg></template>
                </button>
                <button @click="open = ! open" class="text-[var(--text-main)]"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path :class="{'hidden': open, 'inline-flex': ! open }" d="M4 8h16M4 16h12" /><path :class="{'hidden': ! open, 'inline-flex': open }" d="M6 18L18 6M6 6l12 12" /></svg></button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="lg:hidden bg-[var(--bg-primary)] border-t border-[var(--border-color)] pb-10 px-8 transition-colors duration-500">
        <div class="flex flex-col gap-6 pt-8">
            @auth
                @foreach($navLinks as $link)
                    <a href="{{ $link['url'] }}" class="text-[11px] font-bold uppercase tracking-[0.3em] {{ Request::is(trim($link['url'], '/')) ? 'text-cyan-500' : 'text-[var(--text-muted)]' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            @else
                <a href="{{ route('login') }}" class="text-[11px] font-bold uppercase tracking-[0.3em] text-[var(--text-main)]">Login</a>
                <a href="{{ route('register') }}" class="text-[11px] font-bold uppercase tracking-[0.3em] text-[var(--text-main)]">Register</a>
            @endauth
        </div>
    </div>
</nav>