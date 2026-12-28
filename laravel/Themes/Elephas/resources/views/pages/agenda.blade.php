{{--
    Pagina Folio + Volt — DA VERIFICARE su clone. Dati sintetici di scaffold.
    Design audit: sintesi conteggi, filtri con aiuto/reset, conteggio risultati,
    tabella scorribile da tastiera, <time>, intestazioni i18n (prima hardcoded IT).
--}}
<x-pub_theme::layout :title="__('pub_theme::theme.nav_agenda')" current="agenda">
    <section class="section"><div class="wrap stack">
        <div>
            <p class="eyebrow">{{ __('pub_theme::theme.eyebrow_prototype') }}</p>
            <h1 class="page">{{ __('pub_theme::theme.agenda_title') }}</h1>
            <p class="demo-note">{{ __('pub_theme::theme.demo_data') }}</p>
        </div>
        <ul class="summary" aria-label="{{ __('pub_theme::theme.agenda_summary_label') }}">
            @foreach(__('pub_theme::theme.agenda_summary') as $item)
                <li><strong>{{ $item['value'] }}</strong><span>{{ $item['label'] }}</span></li>
            @endforeach
        </ul>
        {{-- DA VERIFICARE: binding Volt filtri + query scadenze reali (policy) su clone --}}
        <form class="filters" action="/agenda" method="get">
            <div class="form-grid">
                <div>
                    <label for="q">{{ __('pub_theme::theme.filter_search') }}</label>
                    <input id="q" name="q" type="search" autocomplete="off" placeholder="{{ __('pub_theme::theme.filter_search_placeholder') }}" aria-describedby="q-aiuto">
                    <p class="field-help" id="q-aiuto">{{ __('pub_theme::theme.filter_search_help') }}</p>
                </div>
                <div>
                    <label for="stato">{{ __('pub_theme::theme.filter_status') }}</label>
                    <select id="stato" name="stato">
                        <option value="">{{ __('pub_theme::theme.filter_status_all') }}</option>
                        @foreach(__('pub_theme::theme.statuses') as $status)<option>{{ $status }}</option>@endforeach
                    </select>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">{{ __('pub_theme::theme.filter_submit') }}</button>
                    <a class="btn btn--ghost" href="/agenda">{{ __('pub_theme::theme.filter_reset') }}</a>
                </div>
            </div>
        </form>
        <p class="result-count" role="status">{{ __('pub_theme::theme.agenda_result_count') }}</p>
        <p class="scroll-hint">{{ __('pub_theme::theme.table_scroll_hint') }}</p>
        <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('pub_theme::theme.agenda_table_label') }}"><table>
            <caption>{{ __('pub_theme::theme.agenda_caption') }}</caption>
            <thead><tr>
                <th scope="col">{{ __('pub_theme::theme.col_client') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_control') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_due') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_status') }}</th>
            </tr></thead>
            <tbody>
                @foreach(__('pub_theme::theme.agenda_rows') as $row)
                    <tr>
                        <th scope="row">@if($row['href'])<a href="{{ $row['href'] }}">{{ $row['client'] }}</a>@else{{ $row['client'] }}@endif</th>
                        <td>{{ $row['control'] }}</td>
                        <td><time datetime="{{ $row['date'] }}">{{ $row['date_label'] }}</time></td>
                        <td><span class="badge badge--{{ $row['type'] }}">{{ $row['status'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <p>{{ __('pub_theme::theme.status_text_note') }}</p>
    </div></section>
</x-pub_theme::layout>
