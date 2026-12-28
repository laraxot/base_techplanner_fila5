{{--
    Pagina Folio + Volt — DA VERIFICARE su clone. Dati sintetici di scaffold.
    Design audit: dl + tabella + nota allineati al prototipo (prima solo una card: drift).
    DA VERIFICARE: binding cliente reale + policy; mai dati reali nello scaffold.
--}}
<x-pub_theme::layout :title="__('pub_theme::theme.scheda_title')" current="scheda">
    <section class="section"><div class="wrap stack">
        <div>
            <p class="eyebrow">{{ __('pub_theme::theme.eyebrow_prototype') }}</p>
            <h1 class="page">{{ __('pub_theme::theme.scheda_title') }} — {{ __('pub_theme::theme.scheda_client') }}</h1>
            <p class="demo-note">{{ __('pub_theme::theme.demo_data') }}</p>
        </div>
        <dl class="dl">
            @foreach(__('pub_theme::theme.scheda_facts') as $fact)
                <div><dt>{{ $fact['term'] }}</dt><dd>{{ $fact['value'] }}</dd></div>
            @endforeach
        </dl>
        <p class="scroll-hint">{{ __('pub_theme::theme.table_scroll_hint') }}</p>
        <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('pub_theme::theme.scheda_table_label') }}"><table>
            <caption>{{ __('pub_theme::theme.scheda_caption') }}</caption>
            <thead><tr>
                <th scope="col">{{ __('pub_theme::theme.col_control') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_due') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_status') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_document') }}</th>
            </tr></thead>
            <tbody>
                @foreach(__('pub_theme::theme.scheda_rows') as $row)
                    <tr>
                        <th scope="row">{{ $row['control'] }}</th>
                        <td><time datetime="{{ $row['date'] }}">{{ $row['date_label'] }}</time></td>
                        <td><span class="badge badge--{{ $row['type'] }}">{{ $row['status'] }}</span></td>
                        <td>{{ $row['document'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <form action="/scheda-cliente" method="get">
            <div>
                <label for="nota">{{ __('pub_theme::theme.note_label') }}</label>
                <textarea id="nota" name="nota" rows="3" placeholder="{{ __('pub_theme::theme.note_placeholder') }}" aria-describedby="nota-aiuto"></textarea>
                <p class="field-help" id="nota-aiuto">{{ __('pub_theme::theme.note_help') }}</p>
            </div>
            <p class="form-actions">
                <button class="btn" type="submit">{{ __('pub_theme::theme.note_submit') }}</button>
                <a class="btn btn--ghost" href="/agenda">{{ __('pub_theme::theme.back_agenda') }}</a>
            </p>
        </form>
    </div></section>
</x-pub_theme::layout>
