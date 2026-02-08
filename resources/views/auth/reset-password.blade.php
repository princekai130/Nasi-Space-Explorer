<x-app-layout>
    <style>
        /* Konsistensi tanpa header standar */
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
            <div class="absolute top-[10%] left-[10%] w-[60vw] h-[60vh] bg-cyan-500/10 rounded-full blur-[130px] animate-pulse-slow"></div>
            <div class="absolute bottom-[20%] right-[5%] w-[50vw] h-[50vh] bg-purple-500/10 rounded-full blur-[150px] animate-pulse-slow" style="animation-delay: 1.5s;"></div>
        </div>

        <div class="relative z-10 w-full max-w-[500px] animate-fade-in-up">
            
            <div class="text-center mb-10 space-y-3">
                <h4 class="text-[10px] font-black uppercase tracking-[0.8em] text-cyan-500">Security_Override_Protocol</h4>
                <h1 class="text-5xl font-black tracking-tighter uppercase italic text-[var(--text-main)]">
                    Reset <span class="opacity-40">Key.</span>
                </h1>
            </div>

            <div class="auth-glass rounded-[3rem] p-10 md:p-14 shadow-2xl">
                
                <form method="POST" action="{{ route('password.store') }}" class="space-y-7">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Personnel_Identity</label>
                        <input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username"
                               placeholder="IDENTITY@NASI.INTEL"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm font-mono tracking-wider text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-mono text-red-500 uppercase tracking-tighter" />
                    </div>

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">New_Access_Key</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm tracking-widest text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] font-mono text-red-500 uppercase tracking-tighter" />
                    </div>

                    <div class="space-y-3">
                        <label class="text-[9px] font-black uppercase tracking-[0.4em] text-[var(--text-muted)] ml-1">Verify_New_Key</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="w-full input-nebula rounded-2xl px-6 py-4 text-sm tracking-widest text-[var(--text-main)] placeholder:opacity-20">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-[10px] font-mono text-red-500 uppercase tracking-tighter" />
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full py-5 bg-[var(--text-main)] text-[var(--bg-primary)] rounded-2xl text-[10px] font-black uppercase tracking-[0.5em] hover:bg-cyan-500 hover:text-black transition-all duration-500 shadow-xl active:scale-95 group">
                            <span class="flex items-center justify-center gap-3">
                                Re-initialize_Credentials
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-10 flex justify-center items-center gap-6 opacity-20 group hover:opacity-40 transition-opacity">
                <div class="h-px w-10 bg-[var(--text-muted)]"></div>
                <span class="text-[8px] font-mono uppercase tracking-[0.5em]">Recovery_Node: Bandung_Static</span>
                <div class="h-px w-10 bg-[var(--text-muted)]"></div>
            </div>
        </div>
    </div>
</x-app-layout>