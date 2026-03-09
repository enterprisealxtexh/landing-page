@php
    $primary  = config('landing-kit.color_primary', '#1a56db');
    $logo     = config('landing-kit.logo_path');
    $appName  = config('landing-kit.app_name', config('app.name'));
    $loginUrl = config('landing-kit.login_url', '/login');
    $regUrl   = config('landing-kit.register_url', '/register');
@endphp

<nav
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 30"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100' : 'bg-transparent'"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
>
    <div class="mx-auto max-w-8xl px-6 sm:px-10 flex items-center justify-between h-20">

        {{-- Logo --}}
        <a href="/" class="flex items-center gap-2 group shrink-0">
            <img src="{{ $logo }}" alt="{{ $appName }}" class="h-10 w-auto group-hover:scale-105 transition-transform duration-300">
        </a>

        {{-- Desktop links --}}
        <div class="hidden lg:flex items-center gap-10 font-sans font-semibold text-sm text-gray-600">
            <a href="#features" style="--hover:{{ $primary }}" class="hover:text-[var(--hover)] transition-colors">Features</a>
            <a href="#pricing"  style="--hover:{{ $primary }}" class="hover:text-[var(--hover)] transition-colors">Pricing</a>
            <a href="#contact"  style="--hover:{{ $primary }}" class="hover:text-[var(--hover)] transition-colors">Contact</a>
        </div>

        {{-- CTA --}}
        <div class="hidden lg:flex items-center gap-4">
            <a href="{{ $loginUrl }}" class="font-sans font-semibold text-sm text-gray-600 hover:text-gray-900 transition-colors">
                Sign In
            </a>
            <a href="{{ $regUrl }}"
               style="background: {{ $primary }};"
               class="font-heading font-bold text-sm text-white px-5 py-2.5 rounded-xl shadow-lg hover:opacity-90 transition-all hover:-translate-y-0.5">
                Get Started Free
            </a>
        </div>

        {{-- Mobile burger --}}
        <button @click="open = !open" class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition" aria-label="Menu">
            <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="open"  x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition class="lg:hidden bg-white border-t border-gray-100 px-6 py-6 space-y-4 shadow-xl">
        <a href="#features" @click="open=false" class="block font-semibold text-gray-700 py-2">Features</a>
        <a href="#pricing"  @click="open=false" class="block font-semibold text-gray-700 py-2">Pricing</a>
        <a href="#contact"  @click="open=false" class="block font-semibold text-gray-700 py-2">Contact</a>
        <div class="pt-2 border-t border-gray-100 flex flex-col gap-3">
            <a href="{{ $loginUrl }}"    class="text-center font-semibold text-gray-600 py-3 rounded-xl border border-gray-200">Sign In</a>
            <a href="{{ $regUrl }}"      style="background: {{ $primary }};" class="text-center font-bold text-white py-3 rounded-xl">Get Started Free</a>
        </div>
    </div>
</nav>
