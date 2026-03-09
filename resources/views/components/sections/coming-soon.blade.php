@php
    $primary = config('landing-kit.color_primary', '#1a56db');
    $accent  = config('landing-kit.color_accent', '#ff6600');
    $appName = config('landing-kit.app_name', config('app.name'));
@endphp

<section class="py-24 relative overflow-hidden" style="background: {{ $primary }}">
    <div class="absolute -top-10 -right-10 w-96 h-96 bg-blue-400 rounded-full blur-3xl opacity-20 animate-pulse"></div>
    <div class="absolute -bottom-10 -left-10 w-80 h-80 bg-orange-400 rounded-full blur-3xl opacity-10 animate-pulse"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
        <div class="inline-block px-4 py-2 bg-white/10 border border-white/20 rounded-full text-[10px] font-black uppercase tracking-[0.3em] text-blue-200 mb-10">
            {{ $appName }} Unified Future
        </div>

        <h2 class="text-4xl sm:text-7xl font-black text-white mb-10 uppercase tracking-tighter leading-none italic">
            Beyond Just <span style="color: {{ $accent }}" class="drop-shadow-lg">SMS.</span>
        </h2>

        <p class="text-xl text-blue-100 font-medium max-w-3xl mx-auto mb-20 leading-relaxed italic opacity-80">
            We are engineering a truly unified communication stack. The power of multi-channel engagement is coming soon.
        </p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach([
                ['label'=>'WhatsApp',       'badge'=>'Engineering', 'color'=>'#25D366'],
                ['label'=>'Android Gateway','badge'=>'In Testing',  'color'=>$accent],
                ['label'=>'Airtime API',    'badge'=>'Architecture','color'=>'#60a5fa'],
                ['label'=>'Voice Broadcast','badge'=>'Q4 2026',     'color'=>'#f87171'],
            ] as $item)
            <div class="group bg-white/5 border border-white/10 p-8 rounded-[2.5rem] backdrop-blur-xl hover:bg-white/10 transition duration-300 text-center flex flex-col items-center">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300"
                     style="background: {{ $item['color'] }}22; color: {{ $item['color'] }}; border: 1px solid {{ $item['color'] }}33;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <div class="font-black text-sm uppercase tracking-widest text-white mb-2 italic">{{ $item['label'] }}</div>
                <div class="text-[9px] font-black bg-white/10 text-white/60 px-2 py-0.5 rounded-full uppercase italic tracking-widest border border-white/5">{{ $item['badge'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
