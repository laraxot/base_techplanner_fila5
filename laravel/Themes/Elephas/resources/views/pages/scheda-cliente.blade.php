{{--
    Scheda cliente Elephas su dati reali TechPlanner (Client + suoi Control).
    Privacy: stessa policy viewAny di Control dell'agenda; guest senza dati.
    Cliente da ?cliente={id}; senza parametro, primo cliente con controlli.
--}}
@php
    use Illuminate\Support\Carbon;
    use Modules\TechPlanner\Models\Client;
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

    $client = null;
    if ($canView) {
        $clientId = request()->query('cliente');
        $client = Client::query()
            ->with(['controls' => fn ($query) => $query->whereNotNull('next_control_date')->orderBy('next_control_date')])
            ->when(is_numeric($clientId), fn ($query) => $query->whereKey((int) $clientId))
            ->whereHas('controls')
            ->orderBy('id')
            ->first();
    }
    $nextDue = $client?->controls->first()?->next_control_date;
@endphp
<x-pub_theme::layout :title="__('pub_theme::theme.scheda_title')" current="scheda">
    <section class="section"><div class="wrap stack">
        <div>
            <p class="eyebrow">{{ __('pub_theme::theme.eyebrow_prototype') }}</p>
            <h1 class="page">{{ __('pub_theme::theme.scheda_title') }}@if($client) — {{ $client->name }}@endif</h1>
            <p class="demo-note">{{ __('pub_theme::theme.data_source_note') }}</p>
        </div>
        @if (! $canView)
            <p role="status">{{ __('pub_theme::theme.agenda_login_required') }}</p>
        @elseif (! $client)
            <p role="status">{{ __('pub_theme::theme.scheda_empty') }}</p>
        @else
        <dl class="dl">
            <div><dt>{{ __('pub_theme::theme.fact_client') }}</dt><dd>{{ $client->name }}</dd></div>
            <div><dt>{{ __('pub_theme::theme.fact_activity') }}</dt><dd>{{ $client->activity }}</dd></div>
            <div><dt>{{ __('pub_theme::theme.fact_city') }}</dt><dd>{{ $client->city }} ({{ $client->province }})</dd></div>
            <div><dt>{{ __('pub_theme::theme.fact_next_due') }}</dt><dd>@if($nextDue)<time datetime="{{ $nextDue->toDateString() }}">{{ $nextDue->translatedFormat('d M Y') }}</time>@else — @endif</dd></div>
        </dl>
        <p class="scroll-hint">{{ __('pub_theme::theme.table_scroll_hint') }}</p>
        <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('pub_theme::theme.scheda_table_label') }}"><table>
            <caption>{{ __('pub_theme::theme.scheda_caption', ['client' => $client->name]) }}</caption>
            <thead><tr>
                <th scope="col">{{ __('pub_theme::theme.col_control') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_due') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_status') }}</th>
                <th scope="col">{{ __('pub_theme::theme.col_document') }}</th>
            </tr></thead>
            <tbody>
                @foreach($client->controls as $control)
                    @php($status = $statusOf($control->next_control_date))
                    <tr>
                        <th scope="row">{{ $control->control_type->getLabel() }}</th>
                        <td><time datetime="{{ $control->next_control_date->toDateString() }}">{{ $control->next_control_date->translatedFormat('d M Y') }}</time></td>
                        <td><span class="badge badge--{{ $status['type'] }}">{{ __('pub_theme::theme.status_'.$status['key']) }}</span></td>
                        <td>{{ $control->result ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <p class="form-actions">
            <a class="btn btn--ghost" href="/agenda">{{ __('pub_theme::theme.back_agenda') }}</a>
        </p>
        @endif
    </div></section>
</x-pub_theme::layout>
