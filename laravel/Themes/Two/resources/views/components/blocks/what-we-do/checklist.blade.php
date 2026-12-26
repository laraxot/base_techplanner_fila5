@props([
    'title' => '',
    'subtitle' => '',
    'checklist' => [],
    'id' => 'controlli',
    'callout_title' => __('pub_theme::block_defaults.checklist.callout_title.title'),
    'callout_text' => __('pub_theme::block_defaults.checklist.callout_text.message'),
])

<section id="{{ $id }}" class="py-20 bg-gray-50 scroll-mt-20">
    <div class="container mx-auto px-4">
        {{-- Header Section --}}
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">{{ $title }}</h2>
            <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-4xl mx-auto">{{ $subtitle }}</p>

            <div class="bg-orange-50 border-l-4 border-orange-600 p-6 rounded-r-xl max-w-3xl mx-auto text-left">
                <h3 class="font-bold text-orange-700 mb-2">{{ $callout_title }}</h3>
                <p class="text-gray-700 text-sm leading-relaxed">{{ $callout_text }}</p>
            </div>
        </div>

        {{-- Grid: White cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($checklist as $i => $item)
                @php
                    $colors = ['bg-brand-blue', 'bg-brand-green', 'bg-brand-orange', 'bg-purple-600', 'bg-gray-700'];
                    $ci = $i % 5;
                    $bgClass = $colors[$ci];
                    $cardSpan = ($i == 3 && count($checklist) == 5) ? 'md:col-span-2 lg:col-span-2' : '';
                @endphp
                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 {{ $cardSpan }}">
                    <div class="w-12 h-12 {{ $bgClass }} rounded-lg flex items-center justify-center mb-6">
                        <x-pub_theme::ui.icon :name="$item['icon'] ?? null" class="w-6 h-6 text-white" />
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $item['title'] ?? '' }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $item['description'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>