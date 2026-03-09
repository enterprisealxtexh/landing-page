@php
    $cfg     = config('landing-kit.features', []);
    $primary = config('landing-kit.color_primary', '#1a56db');
    $accent  = config('landing-kit.color_accent', '#ff6600');
    $items   = $cfg['items'] ?? [];
@endphp

<section id="features" class="py-24 bg-gray-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-24">
            <h2 class="text-3xl font-black text-gray-900 sm:text-5xl uppercase tracking-tighter">
                {{ $cfg['heading'] ?? 'Engineered for' }}
                <span style="color: {{ $primary }}">Performance</span>
            </h2>
            <div class="mt-4 h-1.5 w-32 mx-auto rounded-full" style="background: {{ $accent }};"></div>
            <p class="mt-8 text-xl text-gray-500 font-medium max-w-2xl mx-auto leading-relaxed">
                {{ $cfg['subheading'] ?? '' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($items as $i => $item)
            @php $color = ($item['color'] ?? 'blue') === 'orange' ? $accent : $primary; @endphp
            <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-blue-500/[0.03] transform transition hover:-translate-y-2 duration-300">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-8 shadow-inner"
                     style="background: {{ $color }}18; color: {{ $color }};">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $item['icon'] !!}
                    </svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 mb-4 uppercase tracking-tighter italic">{{ $item['title'] }}</h3>
                <p class="text-gray-500 font-medium leading-relaxed">{{ $item['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
