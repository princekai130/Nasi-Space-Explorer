<x-app-layout>
    <style>
        /* Tetap konsisten tanpa header standar */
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
            <div class="absolute top-[30%] right-[15%] w-[55vw] h-[55vh] bg-blue-500/10 rounded-full blur-[140px] animate-pulse-slow"></div>
            <div class="absolute bottom-[15%] left-[10%] w-[45vw] h-[45vh] bg-cyan-500/10 rounded-full blur-[120px] animate-pulse-slow" style="animation-delay: 2.5s;"></div>
        </div>

        <div class="relative z-10 w-full max-w-[480px] animate-fade-in-up">
            
            <div class="text-center mb-10 space-y-3">
                <h4 class="text-[10px] font-black uppercase tracking-[0.8em] text-cyan-500">Access_Recovery_Protocol</h4>
                <h1 class="text-5xl font-black tracking-tighter uppercase italic text-[var(--text-main)]">
                    Forgot <span class="opacity-40">Access.</span>
                </h1>
            </div>

            <div class="auth-glass rounded-[3rem] p-10 md:p-14 shadow-2xl">
                
                <div class="mb-10 text-[11px] font-light leading-relaxed text-[var(--text-muted)] italic text-center uppercase tracking-widest">
                    {{ __('Kehilangan kunci akses bukan masalah. Masukkan identitas digital Anda, dan sistem akan mengirimkan tautan pemulihan melalui transmisi email.') }}
                </div>

                <x-auth-session-status class="mb-8 text-center text-[10px] font-mono uppercase tracking-[0.2em] text-cyan-400 bg-cyan-400/5 py-3 rounded-xl border border-cyan-400/10" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-8">
                    @csrf

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Registered_Identity_Link</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                               placeholder="IDENTITY@NASI.INTEL"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm font-mono tracking-wider text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-mono text-red-500 uppercase tracking-tighter" />
                    </div>

                    <div class="pt-4 space-y-6">
                        <button type="submit" class="w-full py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl text-[10px] font-black uppercase tracking-[0.5em] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95 group">
                            <span class="flex items-center justify-center gap-3">
                                Dispatch_Recovery_Link
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:-translate-y-1 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                        </button>

                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] hover:text-cyan-500 transition-all">
                                ← Return_to_Terminal
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="mt-10 flex justify-center items-center gap-6 opacity-20 group hover:opacity-40 transition-opacity">
                <div class="h-px w-10 bg-[var(--border-color)]"></div>
                <span class="text-[8px] font-mono uppercase tracking-[0.5em]">Transmission_Encrypted</span>
                <div class="h-px w-10 bg-[var(--border-color)]"></div>
            </div>
        </div>
    </div>
</x-app-layout>