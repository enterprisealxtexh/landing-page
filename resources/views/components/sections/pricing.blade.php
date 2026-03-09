@php
    $cfg     = config('landing-kit.pricing', []);
    $primary = config('landing-kit.color_primary', '#1a56db');
    $accent  = config('landing-kit.color_accent', '#ff6600');
    $regUrl  = config('landing-kit.register_url', '/register');

    // Support dynamic model or static config plans
    $model = $cfg['use_model'] ?? null;
    if ($model && class_exists($model)) {
        $plans = $model::orderBy('base_price', 'asc')->get()->map(fn($p) => [
            'name'          => $p->package_name ?? $p->name,
            'price'         => number_format($p->base_price),
            'units'         => number_format($p->units),
            'cost_per_unit' => $p->cost_per_unit,
            'popular'       => $p->base_price == 1000,
        ])->toArray();
    } else {
        $plans = $cfg['plans'] ?? [];
    }
@endphp

<section id="pricing" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold sm:text-4xl uppercase tracking-wider"
                style="color: {{ $primary }}">
                {{ $cfg['heading'] ?? 'Pricing That Scales With You' }}
            </h2>
            <div class="mt-2 h-1.5 w-24 mx-auto rounded-full" style="background: {{ $accent }};"></div>
            <p class="mt-4 text-xl text-gray-600 font-medium">Transparent pricing for every business size. No hidden fees.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min(count($plans) + 1, 5) }} gap-8">
            @foreach($plans as $plan)
            @php $pop = $plan['popular'] ?? false; @endphp
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border transform transition hover:scale-105 duration-300 relative
                        {{ $pop ? 'ring-4' : 'border-gray-100' }}"
                 style="{{ $pop ? 'border-color:' . $accent . '; --tw-ring-color:' . $accent . '20;' : '' }}">
                @if($pop)
                <div class="text-white text-[10px] font-black uppercase tracking-widest py-1.5 text-center"
                     style="background: {{ $accent }}">
                    Most Popular Choice
                </div>
                @endif
                <div class="p-8 text-center {{ $pop ? 'pt-4' : '' }}">
                    <h3 class="text-lg font-black text-gray-900 mb-6 uppercase tracking-tight">{{ $plan['name'] }}</h3>
                    <div class="flex flex-col items-center justify-center mb-8 bg-blue-50/50 py-6 rounded-2xl border border-blue-100/50">
                        <span class="text-xs font-bold text-blue-600 mb-1 uppercase tracking-widest">Starting From</span>
                        <span class="text-4xl font-black" style="color: {{ $primary }}">
                            KES {{ $plan['price'] }}
                        </span>
                    </div>
                    <div class="space-y-5 text-gray-700 font-medium mb-10">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>{{ $plan['units'] }} SMS Units</span>
                        </div>
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>KES {{ $plan['cost_per_unit'] }} per Unit</span>
                        </div>
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>Lifetime Validity</span>
                        </div>
                    </div>
                    <a href="{{ $regUrl }}"
                       class="block w-full py-4 rounded-xl font-black uppercase text-xs tracking-widest transition duration-300 shadow-lg text-white"
                       style="background: {{ $pop ? $accent : $primary }}">
                        Select Plan
                    </a>
                </div>
            </div>
            @endforeach

            {{-- Corporate card --}}
            <div class="bg-gray-900 rounded-2xl shadow-2xl overflow-hidden p-1 border-2 border-gray-800">
                <div class="bg-gray-900 h-full rounded-2xl p-8 text-center flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-black text-white mb-6 uppercase tracking-tight">Corporate</h3>
                        <div class="flex flex-col items-center justify-center mb-8 bg-white/5 py-6 rounded-2xl border border-white/10">
                            <span class="text-xs font-bold text-gray-400 mb-1 uppercase tracking-widest">Enterprise volume</span>
                            <span class="text-4xl font-black text-white uppercase italic">Flexible</span>
                        </div>
                        <div class="space-y-5 text-gray-300 font-medium mb-10 text-sm">
                            <p class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                100,000+ Units
                            </p>
                            <p class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Custom API Throttling
                            </p>
                            <p class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" style="color: {{ $accent }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Priority Support
                            </p>
                        </div>
                    </div>
                    <a href="#contact"
                       class="mt-auto block w-full bg-white text-gray-900 font-black uppercase text-xs tracking-widest py-4 rounded-xl hover:bg-gray-100 transition duration-300">
                        Discuss Pricing
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
