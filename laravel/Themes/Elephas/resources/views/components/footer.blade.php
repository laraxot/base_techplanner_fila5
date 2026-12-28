{{-- Footer teal scuro. Design audit: link in lista con target 44px (prima inline ~20px).
     Contatti placeholder demo: nessun dato reale nello scaffold. --}}
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <p><strong>{{ __('pub_theme::theme.app_name') }}</strong></p>
            <p>{{ __('pub_theme::theme.footer_tagline') }}</p>
        </div>
        <div>
            <p><strong>{{ __('pub_theme::theme.footer_contacts') }}</strong></p>
            <p>{{ __('pub_theme::theme.footer_demo_contacts') }}</p>
        </div>
        <nav aria-label="{{ __('pub_theme::theme.footer_nav') }}">
            <p><strong>{{ __('pub_theme::theme.footer_links') }}</strong></p>
            <ul class="footer-links">
                <li><a href="/">{{ __('pub_theme::theme.nav_home') }}</a></li>
                <li><a href="/agenda">{{ __('pub_theme::theme.nav_agenda') }}</a></li>
                <li><a href="/scheda-cliente">{{ __('pub_theme::theme.nav_scheda') }}</a></li>
            </ul>
            <p>{{ __('pub_theme::theme.demo_data') }}</p>
        </nav>
    </div>
</footer>
