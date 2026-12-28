@props(['title', 'text', 'href' => '/agenda', 'label' => null])
<section class="section"><div class="wrap"><div class="cta-band">
    <h2>{{ $title }}</h2>
    <p>{{ $text }}</p>
    <p><a class="btn" href="{{ $href }}">{{ $label ?? __('pub_theme::theme.cta_agenda') }}</a></p>
</div></div></section>
