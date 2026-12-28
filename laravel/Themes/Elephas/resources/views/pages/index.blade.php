{{--
    Pagina Folio + Volt — DA VERIFICARE sintassi su clone Laraxot. Niente Http/Controllers.
    Design audit: hero 2 colonne con pannello prossime scadenze (dati sintetici),
    sezione "perche" e demo-note allineati al prototipo (prima assenti: drift).
--}}
<x-pub_theme::layout :title="__('pub_theme::theme.nav_home')" current="home">
    <section class="hero"><div class="wrap hero-grid">
        <div>
            <p class="eyebrow">{{ __('pub_theme::theme.hero_eyebrow') }}</p>
            <h1>{{ __('pub_theme::theme.hero_title') }}</h1>
            <p class="lead">{{ __('pub_theme::theme.hero_lead') }}</p>
            <p class="demo-note">{{ __('pub_theme::theme.demo_data') }}</p>
            <div class="hero-actions">
                <a class="btn" href="/agenda">{{ __('pub_theme::theme.cta_agenda') }}</a>
                <a class="btn btn--ghost" href="/scheda-cliente">{{ __('pub_theme::theme.cta_scheda') }}</a>
            </div>
        </div>
        <aside class="hero-panel" aria-labelledby="prossime-scadenze">
            <h2 id="prossime-scadenze">{{ __('pub_theme::theme.hero_panel_title') }}</h2>
            <ul>
                @foreach(__('pub_theme::theme.hero_panel_rows') as $row)
                    <li><span><strong>{{ $row['client'] }}</strong><span class="when">{{ $row['label'] }} · <time datetime="{{ $row['date'] }}">{{ $row['date_label'] }}</time></span></span><span class="badge badge--{{ $row['type'] }}">{{ $row['status'] }}</span></li>
                @endforeach
            </ul>
            <p><a href="/agenda">{{ __('pub_theme::theme.hero_panel_link') }}</a></p>
        </aside>
    </div></section>
    <section class="section section--alt"><div class="wrap">
        <h2>{{ __('pub_theme::theme.services_title') }}</h2>
        <p class="section-intro">{{ __('pub_theme::theme.services_intro') }}</p>
        <div class="grid">
            @foreach(__('pub_theme::theme.services') as $service)
                <x-pub_theme::card :title="$service['title']" :badge="$service['badge']"><p>{{ $service['text'] }}</p></x-pub_theme::card>
            @endforeach
        </div>
    </div></section>
    <section class="section"><div class="wrap">
        <h2>{{ __('pub_theme::theme.why_title') }}</h2>
        <div class="grid">
            @foreach(__('pub_theme::theme.why') as $item)
                <x-pub_theme::card :title="$item['title']"><p>{{ $item['text'] }}</p></x-pub_theme::card>
            @endforeach
        </div>
    </div></section>
    <x-pub_theme::cta :title="__('pub_theme::theme.cta_title')" :text="__('pub_theme::theme.cta_text')" />
</x-pub_theme::layout>
