<x-app-layout>
    <div class="min-h-screen bg-[var(--bg-primary)] text-[var(--text-main)] font-sans selection:bg-cyan-500/30 transition-colors duration-500 pb-32">
        
        <div class="relative py-20 overflow-hidden border-b border-[var(--border-color)] bg-[var(--bg-primary)]">
            <div class="max-w-7xl mx-auto px-8 relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-end gap-10">
                    <div class="space-y-4">
                        <h4 class="text-cyan-500 font-black text-[10px] tracking-[0.8em] uppercase animate-fade-in">Verifikasi_Identitas</h4>
                        <h1 class="text-6xl md:text-7xl font-black tracking-tighter uppercase italic italic-adaptive leading-none transition-all">
                            Identitas <span class="text-[var(--text-main)]">Personel</span>
                        </h1>
                    </div>
                    
                    <div class="flex items-center gap-6 bg-[var(--bg-secondary)] border border-[var(--border-color)] px-10 py-5 rounded-[2.5rem] shadow-sm">
                        <div class="text-right">
                            <p class="text-[8px] text-[var(--text-muted)] uppercase tracking-[0.3em] mb-1 font-bold">Status_Registrasi</p>
                            <p class="text-2xl font-black font-mono tracking-tighter text-emerald-500 animate-pulse">AKTIF</p>
                        </div>
                        <div class="h-10 w-[1px] bg-[var(--border-color)]"></div>
                        <div class="w-10 h-10 rounded-2xl bg-[var(--bg-primary)] border border-[var(--border-color)] flex items-center justify-center text-xs font-black italic shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute top-0 right-0 w-[40vw] h-full bg-cyan-500/[0.02] blur-[120px] pointer-events-none"></div>
        </div>

        <div class="max-w-7xl mx-auto px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <div class="lg:col-span-4 space-y-8">
                    <div class="p-10 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] space-y-6 shadow-sm">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-cyan-500">Ikhtisar_Keamanan</h3>
                        <p class="text-xs text-[var(--text-muted)] leading-relaxed italic">
                            Kelola kredensial digital dan parameter akses terminal Anda. Pastikan kunci enkripsi Anda tetap rahasia.
                        </p>
                        <div class="pt-6 border-t border-[var(--border-color)] space-y-4">
                            <div class="flex justify-between text-[9px] font-mono uppercase tracking-widest">
                                <span class="opacity-40">Enkripsi</span>
                                <span class="text-cyan-500 font-bold">AES-256-Aktif</span>
                            </div>
                            <div class="flex justify-between text-[9px] font-mono uppercase tracking-widest">
                                <span class="opacity-40">Asal_Node</span>
                                <span class="text-[var(--text-main)] font-bold">Bandung_IX</span>
                            </div>
                        </div>
                    </div>

                    <div class="hidden lg:block pt-10 opacity-20 group hover:opacity-40 transition-opacity text-center">
                        <span class="text-[8px] font-mono uppercase tracking-[0.8em]">Integritas_Sistem_Terkunci</span>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-12">
                    
                    <div class="group relative">
                        <div class="absolute -inset-px bg-gradient-to-br from-cyan-500/10 to-transparent rounded-[3rem] opacity-0 group-hover:opacity-100 transition duration-700"></div>
                        <div class="relative p-10 md:p-14 bg-[var(--bg-primary)] border border-[var(--border-color)] rounded-[3rem] shadow-sm transition-all duration-500 hover:shadow-2xl">
                            <div class="flex items-center gap-4 mb-12">
                                <span class="text-[10px] font-black font-mono text-cyan-500">01.</span>
                                <h2 class="text-xs font-black uppercase tracking-[0.5em]">Registrasi_Utama</h2>
                            </div>
                            <div class="max-w-2xl profile-form-custom">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="relative p-10 md:p-14 bg-[var(--bg-secondary)] border border-[var(--border-color)] rounded-[3rem] shadow-sm transition-all duration-500 hover:bg-[var(--bg-primary)] hover:border-cyan-500/30">
                            <div class="flex items-center gap-4 mb-12">
                                <span class="text-[10px] font-black font-mono text-cyan-500">02.</span>
                                <h2 class="text-xs font-black uppercase tracking-[0.5em]">Rotasi_Kunci_Akses</h2>
                            </div>
                            <div class="max-w-2xl profile-form-custom">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="relative p-10 md:p-14 bg-red-500/5 border border-red-500/10 rounded-[3rem] transition-all duration-500 hover:bg-red-500/10">
                            <div class="flex items-center gap-4 mb-12">
                                <span class="text-[10px] font-black font-mono text-red-500">03.</span>
                                <h2 class="text-xs font-black uppercase tracking-[0.5em] text-red-500">Terminasi_Terminal</h2>
                            </div>
                            <div class="max-w-2xl profile-form-custom">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        /* Efek Teks Miring Adaptif */
        .italic-adaptive {
            -webkit-text-stroke: 1px var(--text-muted);
            color: transparent;
            opacity: 0.8;
        }
        .dark .italic-adaptive {
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.2);
        }

        /* Injeksi gaya kustom ke elemen formulir bawaan Laravel */
        .profile-form-custom input, 
        .profile-form-custom textarea {
            background-color: var(--bg-secondary) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px !important;
            color: var(--text-main) !important;
            font-size: 0.875rem !important;
            padding: 1rem 1.25rem !important;
            transition: all 0.3s ease !important;
            width: 100%;
        }

        .profile-form-custom input:focus {
            border-color: #22d3ee !important;
            box-shadow: 0 0 15px rgba(34, 211, 238, 0.1) !important;
            outline: none !important;
        }

        .profile-form-custom label {
            font-size: 9px !important;
            font-weight: 900 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.2em !important;
            color: var(--text-muted) !important;
            margin-bottom: 0.75rem !important;
            display: block;
        }

        .profile-form-custom button {
            background-color: var(--text-main) !important;
            color: var(--bg-primary) !important;
            text-transform: uppercase !important;
            letter-spacing: 0.3em !important;
            font-size: 10px !important;
            font-weight: 900 !important;
            padding: 1rem 2rem !important;
            border-radius: 14px !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .profile-form-custom button:hover {
            background-color: #22d3ee !important;
            color: #000 !important;
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(34, 211, 238, 0.2);
        }

        /* Styling khusus tombol hapus (merah) jika ada */
        .profile-form-custom button.bg-red-600 {
            background-color: #ef4444 !important;
            color: white !important;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1.2s ease-out forwards; }
    </style>
</x-app-layout>