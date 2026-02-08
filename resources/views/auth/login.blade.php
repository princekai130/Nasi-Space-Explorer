<x-app-layout>
    <style>
        /* Sembunyikan Header jika ada di layout utama khusus halaman ini */
        header { display: none !important; }
        
        .auth-glass {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
        }

        .dark .auth-glass {
            background: rgba(0, 0, 0, 0.4);
        }

        .input-nebula {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-nebula:focus {
            border-color: #22d3ee;
            box-shadow: 0 0 20px rgba(34, 211, 238, 0.1);
            outline: none;
        }
    </style>

    <div class="min-h-screen relative flex items-center justify-center px-6 overflow-hidden bg-[var(--bg-primary)] transition-colors duration-500">
        
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute top-[20%] left-[10%] w-[60vw] h-[60vh] bg-cyan-500/10 rounded-full blur-[120px] animate-pulse-slow"></div>
            <div class="absolute bottom-[10%] right-[10%] w-[50vw] h-[50vh] bg-purple-500/10 rounded-full blur-[150px] animate-pulse-slow" style="animation-delay: 2s;"></div>
        </div>

        <div class="relative z-10 w-full max-w-[480px] animate-fade-in-up">
            
            <div class="text-center mb-10 space-y-3">
                <h4 class="text-[10px] font-black uppercase tracking-[0.8em] text-cyan-500">Secure_Access_Point</h4>
                <h1 class="text-5xl font-black tracking-tighter uppercase italic text-[var(--text-main)]">
                    Initiate <span class="opacity-40">Login.</span>
                </h1>
            </div>

            <div class="auth-glass rounded-[3rem] p-10 md:p-14 shadow-2xl">
                
                <x-auth-session-status class="mb-6 text-[10px] font-mono uppercase tracking-widest text-cyan-400" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-8">
                    @csrf

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Access_Identification</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                               placeholder="PROTOCOL@NASI.INTEL"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm font-mono tracking-wider text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-mono text-red-500 uppercase tracking-tighter" />
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)]">Security_Key</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[8px] font-bold uppercase tracking-widest text-cyan-500 hover:text-[var(--text-main)] transition-colors">Recover?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               placeholder="••••••••••••"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm tracking-widest text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] font-mono text-red-500 uppercase tracking-tighter" />
                    </div>

                    <div class="flex items-center justify-between px-2">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" class="rounded-md border-[var(--border-color)] bg-[var(--bg-secondary)] text-cyan-500 focus:ring-cyan-500" name="remember">
                            <span class="ms-3 text-[9px] font-bold uppercase tracking-widest text-[var(--text-muted)] group-hover:text-[var(--text-main)] transition-colors">Maintain_Session</span>
                        </label>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl text-[10px] font-black uppercase tracking-[0.5em] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95 group">
                            <span class="flex items-center justify-center gap-3">
                                Authorize_Entry
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>

                <div class="mt-12 pt-8 border-t border-[var(--border-color)] text-center">
                    <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-[var(--text-muted)] mb-4">New unit detected?</p>
                    <a href="{{ route('register') }}" class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-main)] hover:text-cyan-500 transition-all border-b border-current hover:border-cyan-500 pb-1">
                        Register_Access
                    </a>
                </div>
            </div>

            <div class="mt-10 flex justify-center items-center gap-6 opacity-20 group hover:opacity-40 transition-opacity">
                <div class="h-px w-10 bg-[var(--text-muted)]"></div>
                <span class="text-[8px] font-mono uppercase tracking-[0.5em]">Auth_Node: Bandung_IX</span>
                <div class="h-px w-10 bg-[var(--text-muted)]"></div>
            </div>
        </div>
    </div>
</x-app-layout>