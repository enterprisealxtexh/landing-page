@php
    $primary  = config('landing-kit.color_primary', '#1a56db');
    $accent   = config('landing-kit.color_accent', '#ff6600');
    $appName  = config('landing-kit.app_name', config('app.name'));
    $company  = config('landing-kit.company_name', 'Alxtexh Enterprise');
    $email    = config('landing-kit.support_email', '');
    $phone    = config('landing-kit.phone', '');
    $logo     = config('landing-kit.logo_path');
@endphp

<footer class="bg-gray-900 pt-24 pb-12 relative overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-6 sm:px-10 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-12 mb-16">

            {{-- Brand Column --}}
            <div class="col-span-2">
                <a href="/" class="inline-block mb-6 hover:opacity-90 transition-opacity">
                    <img src="{{ $logo }}" alt="{{ $appName }}" class="h-12 w-auto">
                </a>
                <p class="text-gray-400 text-sm leading-relaxed max-w-xs mb-8">
                    {{ config('landing-kit.description') }}
                </p>
                <ul class="space-y-3">
                    @if($email)
                    <li class="flex items-center gap-3 text-gray-400 text-sm">
                        <svg class="w-4 h-4 shrink-0" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $email }}" class="hover:text-white transition-colors">{{ $email }}</a>
                    </li>
                    @endif
                    @if($phone)
                    <li class="flex items-center gap-3 text-gray-400 text-sm">
                        <svg class="w-4 h-4 shrink-0" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="hover:text-white transition-colors">{{ $phone }}</a>
                    </li>
                    @endif
                </ul>
            </div>

            {{-- Product --}}
            <div class="col-span-1">
                <h4 class="text-white font-semibold text-xs uppercase tracking-widest mb-6">Product</h4>
                <ul class="space-y-4">
                    <li><a href="#features" class="text-gray-400 text-sm hover:text-white transition-colors">Features</a></li>
                    <li><a href="#pricing"  class="text-gray-400 text-sm hover:text-white transition-colors">Pricing</a></li>
                    <li><a href="#contact"  class="text-gray-400 text-sm hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div class="col-span-1">
                <h4 class="text-white font-semibold text-xs uppercase tracking-widest mb-6">Company</h4>
                <ul class="space-y-4">
                    <li><a href="#" class="text-gray-400 text-sm hover:text-white transition-colors">About Us</a></li>
                    <li><a href="#" class="text-gray-400 text-sm hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="text-gray-400 text-sm hover:text-white transition-colors">Terms of Service</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div class="col-span-2 md:col-span-2 lg:col-span-1">
                <h4 class="text-white font-semibold text-xs uppercase tracking-widest mb-6">Stay Updated</h4>
                <p class="text-gray-400 text-sm mb-5">Get platform updates delivered to you.</p>
                <form class="flex gap-2">
                    <input type="email" placeholder="your@email.com"
                           class="bg-white/5 border border-white/10 rounded-lg px-4 py-3 w-full text-white text-sm placeholder:text-gray-600 outline-none transition">
                    <button type="submit" class="p-3 rounded-lg text-white hover:opacity-90 transition shrink-0"
                            style="background: {{ $primary }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="pt-8 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-gray-500 text-xs">
                © {{ date('Y') }} <span class="text-gray-300 font-semibold">{{ $company }}</span>. All rights reserved.
            </p>
            <div class="flex items-center gap-6">
                <a href="#" class="text-gray-500 text-xs hover:text-white transition">Security</a>
                @if($email)
                <a href="mailto:{{ $email }}" class="text-gray-500 text-xs hover:text-white transition">Support</a>
                @endif
            </div>
        </div>
    </div>
</footer>
