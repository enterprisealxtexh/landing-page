@props(['code', 'title', 'description'])

@php
    $email = config('landing-kit.errors.support_email') ?? config('landing-kit.support_email', '');
@endphp

<x-landing-kit::layouts.app>
    <div class="relative flex flex-col items-center justify-center px-6 pt-36 pb-20 overflow-hidden bg-[#f8f9ff]">

        {{-- Dot grid --}}
        <div class="pointer-events-none absolute inset-0"
             style="background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 28px 28px; opacity: 0.5;"></div>

        {{-- Blue radial glow --}}
        <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[300px] rounded-full"
             style="background: radial-gradient(ellipse, rgba(26,86,219,0.1) 0%, transparent 70%);"></div>

        <div class="relative z-10 flex flex-col items-center text-center">

            {{-- Illustration --}}
            <div class="mb-6">{{ $icon }}</div>

            {{-- Error code gradient --}}
            <div class="font-heading font-black leading-none mb-4 select-none"
                 style="font-size: clamp(4rem, 10vw, 6.5rem); background: linear-gradient(135deg, #1a56db 0%, #6366f1 55%, #0ea5e9 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                {{ $code }}
            </div>

            {{-- Divider pill --}}
            <div class="w-10 h-1 rounded-full mb-6"
                 style="background: linear-gradient(90deg, #1a56db, #6366f1);"></div>

            <h1 class="font-heading font-black text-2xl sm:text-3xl text-gray-900 mb-4">{{ $title }}</h1>
            <p class="font-sans text-gray-500 text-sm sm:text-base max-w-sm mx-auto mb-10 leading-relaxed">{{ $description }}</p>

            <div class="flex flex-row items-center gap-4">
                <a href="/"
                   class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-bold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg"
                   style="background: #1a56db; box-shadow: 0 4px 14px rgba(26,86,219,0.35);">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Go Home
                </a>
                @if($email)
                <a href="mailto:{{ $email }}"
                   class="inline-flex items-center gap-2 rounded-xl border-2 border-gray-300 bg-white px-6 py-3 text-sm font-bold text-gray-700 transition-all hover:-translate-y-0.5 hover:border-[#1a56db] hover:text-[#1a56db]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Contact Support
                </a>
                @endif
            </div>
        </div>
    </div>
</x-landing-kit::layouts.app>
