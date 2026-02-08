<x-app-layout>
    <style>
        /* Konsistensi dengan halaman login */
        header { display: none !important; }
        
        .auth-glass {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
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

    <div class="min-h-screen relative flex items-center justify-center px-6 py-20 overflow-hidden bg-[var(--bg-primary)] transition-colors duration-500">
        
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute top-[10%] right-[10%] w-[60vw] h-[60vh] bg-purple-500/10 rounded-full blur-[130px] animate-pulse-slow"></div>
            <div class="absolute bottom-[20%] left-[5%] w-[50vw] h-[50vh] bg-cyan-500/10 rounded-full blur-[150px] animate-pulse-slow" style="animation-delay: 1.5s;"></div>
        </div>

        <div class="relative z-10 w-full max-w-[520px] animate-fade-in-up">
            
            <div class="text-center mb-10 space-y-3">
                <h4 class="text-[10px] font-black uppercase tracking-[0.8em] text-cyan-500">System_Onboarding_Protocol</h4>
                <h1 class="text-5xl font-black tracking-tighter uppercase italic text-[var(--text-main)]">
                    Register <span class="opacity-40">Unit.</span>
                </h1>
            </div>

            <div class="auth-glass rounded-[3rem] p-10 md:p-14 shadow-2xl">
                
                <form method="POST" action="{{ route('register') }}" class="space-y-7">
                    @csrf

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Personnel_Full_Name</label>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                               placeholder="COMMANDER NAME"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm font-bold uppercase tracking-widest text-[var(--text-main)] placeholder:opacity-10">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-[10px] font-mono text-red-500 uppercase" />
                    </div>

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Digital_Identity_Link</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                               placeholder="IDENTITY@NASI.INTEL"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm font-mono tracking-wider text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-mono text-red-500 uppercase" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Access_Key</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   placeholder="••••••••"
                                   class="w-full input-nebula rounded-2xl px-6 py-4 text-sm tracking-widest text-[var(--text-main)] placeholder:opacity-20">
                        </div>

                        <div class="space-y-3">
                            <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Verify_Key</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   placeholder="••••••••"
                                   class="w-full input-nebula rounded-2xl px-6 py-4 text-sm tracking-widest text-[var(--text-main)] placeholder:opacity-20">
                        </div>
                    </div>
                    <div class="px-1">
                        <x-input-error :messages="$errors->get('password')" class="text-[10px] font-mono text-red-500 uppercase" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="text-[10px] font-mono text-red-500 uppercase" />
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl text-[10px] font-black uppercase tracking-[0.5em] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95 group">
                            <span class="flex items-center justify-center gap-3">
                                Initialize_Identity
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>

                <div class="mt-12 pt-8 border-t border-[var(--border-color)] text-center">
                    <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-[var(--text-muted)] mb-4">Unit already registered?</p>
                    <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-[0.4em] text-[var(--text-main)] hover:text-cyan-500 transition-all border-b border-current hover:border-cyan-500 pb-1">
                        Access_Terminal
                    </a>
                </div>
            </div>

            <div class="mt-10 flex justify-center items-center gap-8 opacity-20">
                <span class="text-[7px] font-mono uppercase tracking-[0.4em]">Encryption: AES-256</span>
                <span class="text-[7px] font-mono uppercase tracking-[0.4em]">Protocol: NASI_V4</span>
            </div>
        </div>
    </div>
</x-app-layout>