<x-app-layout>
    <div class="min-h-screen bg-black text-white font-sans selection:bg-white selection:text-black pb-20">
        
        <div class="relative py-16 overflow-hidden border-b border-white/10 bg-black">
            <div class="absolute inset-0 z-0 opacity-10">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-white rounded-full blur-[150px]"></div>
            </div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-center md:text-left space-y-4">
                    <div class="flex items-center justify-center md:justify-start gap-3">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        <h4 class="text-white/40 font-bold text-[10px] tracking-[0.6em] uppercase">Deep Space Radar</h4>
                    </div>
                    <h1 class="text-6xl font-black tracking-tighter uppercase italic italic-outline">
                        Near Earth <span class="text-white">Objects</span>
                    </h1>
                </div>
                
                <div class="bg-white/[0.03] border border-white/10 px-10 py-5 rounded-[2.5rem] text-center">
                    <p class="text-[9px] text-white/40 uppercase tracking-[0.3em] mb-2 font-bold">Active Threats</p>
                    <p class="text-4xl font-black font-mono text-white tracking-tighter">{{ count($asteroids) }}</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="space-y-20">
                @foreach($asteroids as $a)
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 group">
                        
                        <div class="md:col-span-2 md:row-span-2 relative overflow-hidden bg-white text-black rounded-[3rem] p-12 flex flex-col justify-between transition-all duration-700 group-hover:scale-[0.98]">
                            <div class="absolute top-0 right-0 p-10 opacity-[0.05]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 3V4.06211C15.9388 4.49842 18.4907 6.6433 19.4678 9.42197L19.5541 9.66755C19.7289 10.1648 19.4627 10.7042 18.9654 10.879L18.7198 10.9654C18.2226 11.1402 17.6831 10.8739 17.5083 10.3767L17.422 10.1311C16.8123 8.39719 15.222 7.0583 13.3855 6.78443L13 6.72702V11H15C15.5523 11 16 11.4477 16 12C16 12.5523 15.5523 13 15 13H13V21C13 21.5523 12.5523 22 12 22C11.4477 22 11 21.5523 11 21V13H9C8.44772 13 8 12.5523 8 12C8 11.4477 8.44772 11 9 11H11V6.72702L10.6145 6.78443C8.77803 7.0583 7.18769 8.39719 6.57796 10.1311L6.49168 10.3767C6.31688 10.8739 5.77741 11.1402 5.28017 10.9654L5.03459 10.879C4.53735 10.7042 4.27113 10.1648 4.44593 9.66755L4.53221 9.42197C5.50931 6.6433 8.0612 4.49842 11 4.06211V3Z" />
                                </svg>
                            </div>
                            <div class="relative z-10">
                                <h3 class="text-5xl font-black italic tracking-tighter uppercase leading-none mb-4">{{ $a['name'] }}</h3>
                                <p class="text-black/40 font-mono text-xs tracking-widest uppercase">Registry_ID: NEO-{{ rand(1000,9999) }}</p>
                            </div>
                            <div class="mt-12 relative z-10">
                                <span class="px-6 py-2 rounded-full border {{ $a['is_potentially_hazardous_asteroid'] ? 'border-black bg-black text-white' : 'border-black/10 text-black/60' }} text-[9px] font-black uppercase tracking-[0.3em]">
                                    {{ $a['is_potentially_hazardous_asteroid'] ? 'Threat_Level: Critical' : 'Status: Nominal' }}
                                </span>
                            </div>
                        </div>

                        <div class="md:col-span-2 bg-white/[0.03] border border-white/10 rounded-[3rem] p-10 flex items-center justify-between transition-colors hover:bg-white/[0.05]">
                            <div class="space-y-2">
                                <p class="text-[9px] text-white/30 uppercase tracking-[0.4em] font-bold">Miss Distance</p>
                                <p class="text-4xl font-black font-mono text-white leading-none tracking-tighter">
                                    {{ number_format($a['close_approach_data'][0]['miss_distance']['kilometers'], 0) }} <span class="text-[10px] text-white/20 ml-1">KM</span>
                                </p>
                            </div>
                            <div class="text-right space-y-2">
                                <p class="text-[9px] text-white/30 uppercase tracking-[0.4em] font-bold">Velocity</p>
                                <p class="text-xl font-black font-mono text-white/80 italic tracking-tighter">
                                    {{ round($a['close_approach_data'][0]['relative_velocity']['kilometers_per_hour']) }} <span class="text-[10px] text-white/20">KM/H</span>
                                </p>
                            </div>
                        </div>

                        <div class="bg-white/[0.03] border border-white/10 rounded-[3rem] p-10 flex flex-col justify-center text-center group-hover:border-white/30 transition-all">
                            <p class="text-[9px] text-white/30 uppercase tracking-[0.4em] font-bold mb-4">Estimated Diameter</p>
                            <p class="text-5xl font-black text-white italic tracking-tighter leading-none">
                                {{ round($a['estimated_diameter']['meters']['estimated_diameter_max']) }}<span class="text-sm text-white/20 not-italic ml-2 uppercase">M</span>
                            </p>
                        </div>

                        <div class="bg-white/[0.05] border border-white/10 rounded-[3rem] p-6 flex flex-col items-center justify-center group/btn hover:bg-white transition-all duration-500 cursor-pointer">
                            <form action="/asteroid-favorites" method="POST" class="w-full h-full">
                                @csrf
                                <input type="hidden" name="name" value="{{ $a['name'] }}">
                                <input type="hidden" name="diameter" value="{{ round($a['estimated_diameter']['meters']['estimated_diameter_max']) }} m">
                                <input type="hidden" name="miss_distance" value="{{ $a['close_approach_data'][0]['miss_distance']['kilometers'] }}">
                                <input type="hidden" name="hazardous" value="{{ $a['is_potentially_hazardous_asteroid'] ? 1 : 0 }}">
                                
                                <button type="submit" class="w-full h-full flex flex-col items-center justify-center gap-4">
                                    <div class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center group-hover/btn:bg-black group-hover/btn:border-black transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white group-hover/btn:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>
                                    <span class="text-[9px] font-black text-white group-hover/btn:text-black uppercase tracking-[0.4em] transition-colors">Archive_Entry</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .italic-outline {
            -webkit-text-stroke: 1.5px rgba(255,255,255,0.2);
            color: transparent;
        }
        .group:hover .italic-outline {
            -webkit-text-stroke: 1.5px rgba(255,255,255,1);
            transition: all 0.7s ease;
        }
    </style>
</x-app-layout>