@php
    $primary = config('landing-kit.color_primary', '#1a56db');
    $accent  = config('landing-kit.color_accent', '#ff6600');
    $email   = config('landing-kit.support_email', 'support@example.com');
    $phone   = config('landing-kit.phone', '');
    $loc     = config('landing-kit.location', '');
@endphp

<section id="contact" class="py-24 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-blue-500/[0.05] border border-gray-100 overflow-hidden lg:flex">

            {{-- Info Side --}}
            <div class="p-12 lg:w-1/3 text-white relative" style="background: {{ $primary }}">
                <div class="absolute bottom-0 right-0 w-48 h-48 bg-white/5 rounded-full -mb-24 -mr-24 blur-3xl"></div>
                <h2 class="text-4xl font-black mb-10 tracking-tighter italic">
                    Get In <br>
                    <span style="color: {{ $accent }}">Touch.</span>
                </h2>

                <div class="space-y-12 relative">
                    @if($email)
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center shrink-0 border border-white/10">
                            <svg class="w-6 h-6" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 012-2V7a2 2 0 01-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-blue-200 mb-1">Email Support</div>
                            <div class="font-bold text-lg">{{ $email }}</div>
                        </div>
                    </div>
                    @endif

                    @if($phone)
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center shrink-0 border border-white/10">
                            <svg class="w-6 h-6" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-blue-200 mb-1">WhatsApp</div>
                            <div class="font-bold text-lg">{{ $phone }}</div>
                        </div>
                    </div>
                    @endif

                    @if($loc)
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center shrink-0 border border-white/10">
                            <svg class="w-6 h-6" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-blue-200 mb-1">Location</div>
                            <div class="font-bold text-lg">{{ $loc }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Form Side --}}
            <div class="p-12 lg:w-2/3 bg-white">
                <form action="#" class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-3">Full Name</label>
                        <input type="text" placeholder="John Doe"
                               class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-6 py-4 font-bold text-gray-900 focus:ring-4 focus:ring-blue-100 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-3">Company Email</label>
                        <input type="email" placeholder="john@company.com"
                               class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-6 py-4 font-bold text-gray-900 focus:ring-4 focus:ring-blue-100 outline-none transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-3">Subject</label>
                        <select class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-6 py-4 font-bold text-gray-900 outline-none transition appearance-none">
                            <option>General Inquiry</option>
                            <option>API Integration Support</option>
                            <option>Enterprise Quote</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-3">Message</label>
                        <textarea rows="4" placeholder="How can we help your business?"
                                  class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-6 py-4 font-bold text-gray-900 focus:ring-4 focus:ring-blue-100 outline-none transition"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="w-full text-white py-6 rounded-2xl font-black uppercase text-xs tracking-[0.3em] shadow-2xl hover:opacity-90 transition transform hover:-translate-y-1"
                                style="background: {{ $accent }}">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
