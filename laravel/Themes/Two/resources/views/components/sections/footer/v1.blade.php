@php
    /**
     * Footer Component v1
     * 
     * Receives $blocks as DataCollection<BlockData> from Section component.
     * Each BlockData has: type, slug, data (array), view
     */
    
    // Extract footer data from DataCollection
    $footerBlock = null;
    
    // Handle both DataCollection and array
    if ($blocks instanceof \Spatie\LaravelData\DataCollection) {
        // $blocks is a DataCollection<BlockData>
        foreach ($blocks as $block) {
            // BlockData properties: type, slug, data, view
            if ($block->type === 'footer' && $block->slug === 'main-footer') {
                $footerBlock = $block->data;
                break;
            }
        }
    } elseif (is_array($blocks)) {
        // $blocks is a plain array
        foreach ($blocks as $block) {
            $type = is_array($block) ? ($block['type'] ?? '') : ($block->type ?? '');
            $slug = is_array($block) ? ($block['slug'] ?? '') : ($block->slug ?? '');
            if ($type === 'footer' && $slug === 'main-footer') {
                $footerBlock = is_array($block) ? ($block['data'] ?? []) : ($block->data ?? []);
                break;
            }
        }
    }
    
    // Fallback: if no block found, use empty array
    if (!is_array($footerBlock)) {
        $footerBlock = [];
    }
    
    // Extract sections with defaults
    $brand = $footerBlock['brand'] ?? [
        'name' => 'Sottana Service',
        'subtitle' => __('pub_theme::footer.brand.subtitle.description'),
        'description' => __('pub_theme::footer.sections.brand.description')
    ];
    
    $social = $footerBlock['social'] ?? [];
    
    $normative = $footerBlock['normative'] ?? [
        'title' => __('pub_theme::footer.sections.normative.title'),
        'items' => [
            [
                'label' => 'D.Lgs 101/2020',
                'description' => __('pub_theme::footer.normative.items.dlgs_101.description')
            ],
            [
                'label' => __('pub_theme::footer.normative.items.radiation_experts.label'),
                'description' => __('pub_theme::footer.normative.items.radiation_experts.description')
            ],
            [
                'label' => 'IEC 62353',
                'description' => __('pub_theme::footer.normative.items.iec_62353.description')
            ]
        ]
    ];
    
    $services = $footerBlock['services'] ?? [
        'title' => __('pub_theme::header.navigation.services'),
        'items' => [
            __('pub_theme::footer.services.items.radiation_protection'),
            __('pub_theme::footer.services.items.electromedical'),
            __('pub_theme::footer.services.items.risk_assessment')
        ]
    ];
    
    // Dati d'impresa: unica fonte e' sections/footer.json. Nessun valore di ripiego nel codice: se un dato manca, la riga non si mostra.
    $contactRaw = $footerBlock['contact'] ?? [];
    $contactItems = array_values(array_filter(
        $contactRaw['items'] ?? [],
        static fn ($item): bool => is_array($item) && trim((string) ($item['value'] ?? '')) !== ''
    ));

    $address = null;
    foreach ($contactItems as $item) {
        if (($item['type'] ?? '') === 'address') {
            $address = (string) $item['value'];
            break;
        }
    }

    $contact = [
        'title' => $contactRaw['title'] ?? __('pub_theme::header.navigation.contact'),
        'items' => $contactItems,
        'legal_name' => $contactRaw['legal_name'] ?? null,
        'piva' => $contactRaw['piva'] ?? null,
        'rea' => $contactRaw['rea'] ?? null,
    ];
    
    $legal = $footerBlock['legal'] ?? [
        'copyright' => __('pub_theme::footer.legal.copyright.description'),
        'links' => [
             ['label' => __('pub_theme::footer.legal.privacy.label'), 'url' => route('container0.index', ['container0' => 'privacy'])],
             ['label' => __('pub_theme::footer.legal.terms.label'), 'url' => route('container0.index', ['container0' => 'terms'])]
        ]
    ];
@endphp

<footer role="contentinfo" class="text-white relative overflow-hidden" style="background: linear-gradient(135deg, #1E5A96 0%, #164575 50%, #0d2d4d 100%);">
    <div class="container mx-auto px-6 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-16">
            
            {{-- Column 1: Brand --}}
            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white">{{ $brand['name'] ?? 'Sottana Service' }}</h2>
                <p class="text-white font-semibold uppercase text-xs tracking-widest">{{ $brand['subtitle'] ?? __('pub_theme::footer.brand.subtitle.description') }}</p>
                <p class="text-gray-100 text-sm leading-relaxed">{{ $brand['description'] ?? '' }}</p>
                
                {{-- Social Icons --}}
                @if(!empty($social))
                 <div class="flex gap-3 pt-2">
                     @if(!empty($social['linkedin']))
                     <a href="{{ $social['linkedin'] }}" 
                        target="_blank" 
                        rel="noopener noreferrer" 
                        aria-label="{{ __('pub_theme::footer.social.follow.label', ['network' => 'LinkedIn']) }} {{ __('pub_theme::ui.sections.new_window.label') }}"
                        class="w-11 h-11 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white">
                        <span class="sr-only">LinkedIn</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    @endif
                    @if(!empty($social['facebook']))
                     <a href="{{ $social['facebook'] }}" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        aria-label="{{ __('pub_theme::footer.social.follow.label', ['network' => 'Facebook']) }} {{ __('pub_theme::ui.sections.new_window.label') }}"
                        class="w-11 h-11 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white">
                        <span class="sr-only">Facebook</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if(!empty($social['instagram']))
                     <a href="{{ $social['instagram'] }}" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        aria-label="{{ __('pub_theme::footer.social.follow.label', ['network' => 'Instagram']) }} {{ __('pub_theme::ui.sections.new_window.label') }}"
                        class="w-11 h-11 bg-white/10 rounded-lg flex items-center justify-center hover:bg-pink-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white">
                        <span class="sr-only">Instagram</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    @endif
                </div>
                @endif
            </div>
            
            {{-- Column 2: Normative & Certificazioni --}}
            <div>
                <h3 class="text-lg font-bold mb-5 text-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    {{ $normative['title'] ?? __('pub_theme::footer.sections.normative.title') }}
                </h3>
                <div class="space-y-4">
                    @foreach($normative['items'] ?? [] as $item)
                    <div class="group">
                        @if(is_array($item))
                            <h4 class="font-semibold text-sm text-white group-hover:text-orange-200 transition-colors">{{ $item['label'] ?? '' }}</h4>
                            @if(!empty($item['description']))
                            <p class="text-xs text-gray-100 mt-1 leading-relaxed border-l-2 border-orange-500/50 pl-3">{{ $item['description'] }}</p>
                            @endif
                        @else
                            <p class="text-sm text-gray-100 group-hover:text-white transition-colors">{{ $item }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            
            {{-- Column 3: Servizi --}}
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">{{ $services['title'] ?? __('pub_theme::header.navigation.services') }}</h3>
                {{-- space-y-1 + py-1 sul link: stessa altezza di prima (32px per voce) ma bersaglio di 28px invece di 20 (WCAG 2.5.8, audit #447). --}}
                <ul class="space-y-1">
                    {{-- Voce: testo semplice oppure {label, url}; con url diventa un link interno alla pagina del servizio. --}}
                    @foreach($services['items'] ?? [] as $item)
                    @php
                        $itemLabel = is_array($item) ? (string) ($item['label'] ?? '') : (string) $item;
                        $itemUrl = is_array($item) ? (string) ($item['url'] ?? '') : '';
                    @endphp
                    <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform" aria-hidden="true"></span>
                        @if($itemUrl !== '')
                        <a href="{{ $itemUrl }}" class="inline-block py-1 text-sm text-gray-100 hover:text-white underline-offset-4 hover:underline transition-colors">{{ $itemLabel }}</a>
                        @else
                        <span class="text-sm text-gray-100 group-hover:text-white transition-colors">{{ $itemLabel }}</span>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
            
            {{-- Column 4: Contatti --}}
            <div class="min-w-0">
                <h3 class="text-lg font-bold mb-5 text-white">{{ $contact['title'] ?? __('pub_theme::header.navigation.contact') }}</h3>
                {{-- Mobile: space-y-6 + link con py-3 -my-3 = bersaglio di tocco 44px senza sovrapporsi alle righe vicine. --}}
                <ul class="space-y-6">
                    @foreach($contact['items'] ?? [] as $item)
                    <li class="flex items-start gap-3">
                        @php $itemType = is_array($item) ? ($item['type'] ?? '') : ''; @endphp
                        @switch($itemType)
                            @case('address')
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                @break
                            @case('email')
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                @break
                            @case('phone')
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                @break
                            @case('phone_mobile')
                            @case('mobile')
                                <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                @break
                            @default
                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                        @endswitch
                        <div class="flex flex-col min-w-0 break-words">
                            <span class="text-sm text-gray-100">
                                @if(isset($item['label']) && $item['label'])
                                    <span class="text-xs text-green-300 font-semibold">{{ $item['label'] }}: </span>
                                @endif
                                @php
                                    $contactValue = (string) (is_array($item) ? ($item['value'] ?? '') : $item);
                                    // Mobile: telefono ed e-mail devono essere tappabili (tel:/mailto:), non testo semplice.
                                    $contactHref = match ($itemType) {
                                        'phone', 'mobile', 'phone_mobile' => 'tel:'.preg_replace('/[^\d+]/', '', $contactValue),
                                        'email', 'pec' => 'mailto:'.$contactValue,
                                        default => null,
                                    };
                                @endphp
                                @if($contactHref)
                                    <a href="{{ $contactHref }}" class="inline-block py-3 -my-3 underline underline-offset-2 hover:text-white focus:outline-none focus:ring-2 focus:ring-white rounded">{{ $contactValue }}</a>
                                @else
                                    {{ $contactValue }}
                                @endif
                            </span>
                        </div>
                    </li>
                    @endforeach
                </ul>
                
                {{-- Denominazione, P.IVA & REA --}}
                @if(!empty($contact['legal_name']) || !empty($contact['piva']) || !empty($contact['rea']))
                <div class="mt-4 pt-4 border-t border-white/30 text-xs text-gray-100">
                    @if(!empty($contact['legal_name']))<p class="text-gray-100 font-semibold">{{ $contact['legal_name'] }}</p>@endif
                    @if(!empty($contact['piva']))<p class="text-gray-100"><abbr title="{{ __('pub_theme::footer.contact.vat.title') }}">{{ __('pub_theme::footer.contact.vat.abbr') }}</abbr>: {{ $contact['piva'] }}</p>@endif
                    @if(!empty($contact['rea']))<p class="text-gray-100"><abbr title="{{ __('pub_theme::footer.contact.rea.title') }}">{{ __('pub_theme::footer.contact.rea.abbr') }}</abbr>: {{ $contact['rea'] }}</p>@endif
                </div>
                @endif

                {{-- Mappa Statica (gratuita): il link segue l'indirizzo del JSON, senza richieste a terzi finche' non si clicca. --}}
                @if($address)
                <div class="mt-4">
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="block w-full h-32 rounded-lg overflow-hidden border border-white/20 hover:border-white/40 transition-colors relative group focus:outline-none focus:ring-2 focus:ring-white">
                        {{-- Mobile: immagine sotto la piega -> lazy + dimensioni (niente salto di layout, niente byte sprecati). --}}
                        <img
                            src="{{ asset('assets/techplanner/images/map-via-vanzo.png') }}"
                            loading="lazy" decoding="async" width="400" height="128"
                            alt="{{ __('pub_theme::footer.fields.map.alt') }}"
                            class="w-full h-full object-cover grayscale-[30%] contrast-[1.1] group-hover:grayscale-0 transition-all duration-500"
                        >
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors flex items-center justify-center">
                            <span class="text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity bg-blue-600 px-2 py-1 rounded">{{ __('pub_theme::footer.map.view_on_google.label') }}<span class="sr-only"> {{ __('pub_theme::ui.sections.new_window.label') }}</span></span>
                        </div>
                    </a>
                    <p class="text-xs text-gray-100 mt-1">{{ __('pub_theme::footer.fields.map.helper_text') }}</p>
                    {{-- Licenza ODbL dei dati OpenStreetMap: l'attribuzione accompagna sempre l'immagine. --}}
                    <p class="text-xs text-gray-100"><a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">{{ __('pub_theme::footer.fields.map.attribution') }}<span class="sr-only"> {{ __('pub_theme::ui.sections.new_window.label') }}</span></a></p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    {{-- Bottom Bar --}}
    <div class="border-t border-white/20 bg-[#0F3460]">
        <div class="container mx-auto px-6 py-5">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-100">
                <p>{{ $legal['copyright'] ?? '© 2026 Sottana Service' }}</p>
                @if(!empty($legal['links']))
                {{-- Mobile: flex-wrap (nessun overflow a 320px con piu' link) e py-3 = bersaglio >= 44px. --}}
                <div class="flex flex-wrap items-center justify-center gap-x-4">
                    @foreach($legal['links'] as $link)
                    <a href="{{ $link['url'] ?? '#' }}"
                       class="hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#0F3460] rounded-md px-2 py-3">{{ $link['label'] ?? '' }}</a>
                    @endforeach
                </div>
                @endif
                
                {{-- Back to Top: il footer e' fuori da ogni x-data, quindi @click da solo non partiva (pulsante morto); x-data locale lo attiva.
                     Mobile: 44x44 e scroll animato solo se l'utente non ha chiesto meno movimento. --}}
                <button x-data type="button"
                        @click="window.scrollTo({top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'})"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/5 hover:bg-white/10 transition-colors group border border-white/10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#0F3460]"
                        aria-label="{{ __('pub_theme::footer.actions.back_to_top.label') }}">
                    <svg class="w-4 h-4 text-white/95 group-hover:text-white group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</footer>

{{-- Altri blocchi della sezione footer (per esempio la neve delle feste, blocks.seasonal.snow): ognuno con la propria vista. --}}
@foreach($blocks as $extraBlock)
    @if(! ($extraBlock->type === 'footer' && $extraBlock->slug === 'main-footer') && is_string($extraBlock->view ?? null) && view()->exists($extraBlock->view))
        @include($extraBlock->view, is_array($extraBlock->data) ? $extraBlock->data : [])
    @endif
@endforeach
