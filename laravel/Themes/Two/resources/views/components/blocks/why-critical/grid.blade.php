@props([
    'pre_title' => __('pub_theme::block_defaults.why_critical.pre_title.title'),
    'title' => '',
    'subtitle' => '',
    'points' => [],
])

@php
    $iconBgs = ['bg-red-500/20', 'bg-blue-500/20', 'bg-green-500/20', 'bg-yellow-500/20'];
    $iconTexts = ['text-red-400', 'text-blue-400', 'text-green-400', 'text-yellow-400'];
@endphp

<section class="py-20 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <p class="text-sm font-semibold uppercase tracking-widest text-green-400 mb-3">{{ $pre_title }}</p>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ $title }}</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">{{ $subtitle }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($points as $i => $point)
            @php $ci = $i % 4; @endphp
            <div class="bg-white/5 p-6 rounded-xl border border-white/10 hover:bg-white/10 transition-all duration-300">
                <div class="w-12 h-12 {{ $iconBgs[$ci] }} rounded-lg flex items-center justify-center mb-5">
                    <x-pub_theme::ui.icon :name="$point['icon'] ?? null" class="w-6 h-6 {{ $iconTexts[$ci] }}" />
                </div>

                <h3 class="text-xl font-bold mb-3">{{ $point['title'] ?? '' }}</h3>
                <p class="text-gray-300 leading-relaxed">{{ $point['description'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>