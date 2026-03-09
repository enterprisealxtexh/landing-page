@php
    $cfg     = config('landing-kit.hero', []);
    $primary = config('landing-kit.color_primary', '#1a56db');
    $accent  = config('landing-kit.color_accent', '#ff6600');
    $regUrl  = config('landing-kit.register_url', '/register');
    $stats   = $cfg['stats'] ?? [];
@endphp

<section class="relative pt-32 pb-20 overflow-hidden">

    <div class="absolute inset-0 -z-10">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/6 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-orange-500/6 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-50 rounded-full blur-3xl opacity-30"></div>
    </div>

    <div class="mx-auto max-w-8xl px-6 sm:px-10">

        {{-- Badge --}}
        <div class="flex justify-center mb-8">
            <span class="inline-flex items-center gap-2 bg-blue-50 border border-blue-100 font-sans font-semibold text-xs px-4 py-2 rounded-full"
                  style="color: {{ $primary }}">
                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background: {{ $primary }};"></span>
                {{ $cfg['badge'] ?? config('landing-kit.app_name') . ' · ' . date('Y') }}
            </span>
        </div>

        {{-- Headline --}}
        <h1 class="font-heading font-black text-gray-900 text-center leading-[1.05] tracking-tight mb-6"
            style="font-size: clamp(3rem, 7vw, 6rem);">
            {{ $cfg['headline'] ?? 'Precision Messaging' }}<br>
            <span style="color: {{ $primary }}">{{ $cfg['headline_highlight'] ?? 'Redefined.' }}</span>
        </h1>

        {{-- Sub-copy --}}
        <p class="font-sans text-gray-500 text-center text-lg sm:text-xl max-w-2xl mx-auto leading-relaxed mb-10">
            {{ $cfg['subheadline'] ?? config('landing-kit.description') }}
        </p>

        {{-- CTAs --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
            <a href="{{ $regUrl }}"
               style="background: {{ $primary }};"
               class="font-heading font-bold text-sm text-white px-8 py-4 rounded-xl shadow-2xl hover:opacity-90 transition-all hover:-translate-y-1 w-full sm:w-auto text-center">
                {{ $cfg['cta_primary'] ?? 'Create Free Account →' }}
            </a>
            <a href="#pricing"
               class="font-heading font-bold text-sm text-gray-700 border border-gray-200 bg-white px-8 py-4 rounded-xl hover:border-gray-400 transition-all w-full sm:w-auto text-center">
                {{ $cfg['cta_secondary'] ?? 'View Pricing' }}
            </a>
        </div>

        {{-- Stats --}}
        @if($stats)
        <div class="flex flex-wrap justify-center gap-x-16 gap-y-8 border-t border-gray-100 pt-16">
            @foreach($stats as $i => $stat)
            <div class="text-center">
                <div class="font-heading font-black text-4xl text-gray-900 mb-1">
                    {{ $stat['value'] }}<span style="color: {{ $i % 2 === 0 ? $primary : $accent }}">{{ $stat['suffix'] ?? '' }}</span>
                </div>
                <div class="font-sans text-xs font-semibold uppercase tracking-widest text-gray-400">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>
