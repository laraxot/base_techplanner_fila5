{{-- Header chiaro logo+nav. Design audit: rimossa CTA duplicata in nav
     (restano hero/CTA di pagina; su agenda era un self-link). DA VERIFICARE rotte Folio. --}}
@props(['current' => ''])
<header class="site-header">
    <div class="wrap">
        <a class="brand" href="/">
            <svg width="44" height="44" viewBox="0 0 100 100" fill="none" aria-hidden="true" focusable="false"><ellipse cx="50" cy="60" rx="25" ry="20" fill="#006d77" opacity="0.9"/><ellipse cx="65" cy="50" rx="18" ry="22" fill="#006d77"/><path d="M 83 50 Q 95 45 97 40 Q 98 35 96 30 Q 94 25 90 28 Q 88 30 88 35 Q 88 40 86 45 Q 85 48 83 50 Z" fill="#006d77"/><ellipse cx="75" cy="40" rx="12" ry="15" fill="#006d77" opacity="0.7"/><circle cx="70" cy="48" r="3" fill="white"/><ellipse cx="60" cy="75" rx="6" ry="8" fill="#006d77"/><ellipse cx="40" cy="75" rx="6" ry="8" fill="#006d77"/></svg>
            <span>{{ __('pub_theme::theme.app_name') }}</span>
        </a>
        <nav class="main-nav" aria-label="{{ __('pub_theme::theme.main_nav') }}">
            <a href="/" @if($current === 'home') aria-current="page" @endif>{{ __('pub_theme::theme.nav_home') }}</a>
            <a href="/agenda" @if($current === 'agenda') aria-current="page" @endif>{{ __('pub_theme::theme.nav_agenda') }}</a>
            <a href="/scheda-cliente" @if($current === 'scheda') aria-current="page" @endif>{{ __('pub_theme::theme.nav_scheda') }}</a>
        </nav>
    </div>
</header>
