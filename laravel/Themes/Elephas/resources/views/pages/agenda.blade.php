{{--
    Agenda Elephas su dati reali TechPlanner (Control/Client, seed demo in locale).
    Privacy: le scadenze sono visibili solo a chi supera la policy viewAny di
    Control (staff techplanner/super-admin); guest e cittadini non vedono dati.
--}}
@php
    use Illuminate\Support\Carbon;
    use Modules\TechPlanner\Models\Control;

    $canView = auth()->user()?->can('viewAny', Control::class) ?? false;
    $today = Carbon::today();
    $statusOf = static function (?Carbon $due) use ($today): array {
        if ($due === null) {
            return ['key' => 'scheduled', 'type' => 'info'];
        }
        if ($due->lt($today)) {
            return ['key' => 'overdue', 'type' => 'danger'];
        }
        if ($due->lte($today->copy()->addDays(30))) {
            return ['key' => 'due_soon', 'type' => 'warn'];
        }

        return ['key' => 'scheduled', 'type' => 'info'];
    };

    $all = $canView
        ? Control::query()->with('client')->whereNotNull('next_control_date')->orderBy('next_control_date')->get()
        : collect();
    $summary = [
        ['value' => $all->filter(fn ($c) => $statusOf($c->next_control_date)['key'] === 'overdue')->count(), 'label' => __('pub_theme::theme.summary_overdue')],
        ['value' => $all->filter(fn ($c) => $statusOf($c->next_control_date)['key'] === 'due_soon')->count(), 'label' => __('pub_theme::theme.summary_due_soon')],
        ['value' => $all->count(), 'label' => __('pub_theme::theme.summary_total')],
    ];

    $q = trim((string) request()->query('q', ''));
    $stato = (string) request()->query('stato', '');
    $rows = $all
        ->filter(fn ($c) => $q === '' || str_contains(mb_strtolower(($c->client?->name ?? '').' '.$c->control_type->getLabel()), mb_strtolower($q)))
        ->filter(fn ($c) => $stato === '' || $statusOf($c->next_control_date)['key'] === $stato)
        ->values();
@endphp
<x-pub_theme::layout :title="__('pub_theme::theme.nav_agenda')" current="agenda">
    <section class="section"><div class="wrap stack">
        <div>
            <p class="eyebrow">{{ __('pub_theme::theme.eyebrow_prototype') }}</p>
            <h1 class="page">{{ __('pub_theme::theme.agenda_title') }}</h1>
            <p class="demo-note">{{ __('pub_theme::theme.data_source_note') }}</p>
        </div>
        @if (! $canView)
            <p role="status">{{ __('pub_theme::theme.agenda_login_required') }}</p>
        @else
        <ul class="summary" aria-label="{{ __('pub_theme::theme.agenda_summary_label') }}">
            @foreach($summary as $item)
                <li><strong>{{ $item['value'] }}</strong><span>{{ $item['label'] }}</span></li>
            @endforeach
        </ul>
        <form class="filters" action="/agenda" method="get">
            <div class="form-grid">
                <div>
                    <label for="q">{{ __('pub_theme::theme.filter_search') }}</label>
                    <input id="q" name="q" type="search" autocomplete="off" value="{{ $q }}" placeholder="{{ __('pub_theme::theme.filter_search_placeholder') }}" aria-describedby="q-aiuto">
                    <p class="field-help" id="q-aiuto">{{ __('pub_theme::theme.filter_search_help') }}</p>
                </div>
                <div>
                    <label for="stato">{{ __('pub_theme::theme.filter_status') }}</label>
                    <select id="stato" name="stato">
                        <option value="">{{ __('pub_theme::theme.filter_status_all') }}</option>
                        @foreach(['overdue', 'due_soon', 'scheduled'] as $key)
                            <option value="{{ $key }}" @selected($stato === $key)>{{ __('pub_theme::theme.status_'.$key) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">{{ __('pub_theme::theme.filter_submit') }}</button>
                    <a class="btn btn--ghost" href="/agenda">{{ __('pub_theme::theme.filter_reset') }}</a>
                </div>
            </div>
        </form>
        <p class="result-count" role="status">{{ trans_choice('pub_theme::theme.agenda_result_count', $rows->count(), ['count' => $rows->count()]) }}</p>
        @if ($rows->isEmpty())
            <p role="status">{{ __('pub_theme::theme.agenda_empty') }}</p>
        @else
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
                @foreach($rows as $control)
                    @php($status = $statusOf($control->next_control_date))
                    <tr>
                        <th scope="row"><a href="/scheda-cliente?cliente={{ $control->client_id }}">{{ $control->client?->name }}</a></th>
                        <td>{{ $control->control_type->getLabel() }}</td>
                        <td><time datetime="{{ $control->next_control_date->toDateString() }}">{{ $control->next_control_date->translatedFormat('d M Y') }}</time></td>
                        <td><span class="badge badge--{{ $status['type'] }}">{{ __('pub_theme::theme.status_'.$status['key']) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        @endif
        <p>{{ __('pub_theme::theme.status_text_note') }}</p>
        @endif
    </div></section>
</x-pub_theme::layout>
