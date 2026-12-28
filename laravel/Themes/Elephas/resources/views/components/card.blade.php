@props(['title', 'badge' => null, 'badgeType' => 'info'])
{{-- Design audit: slot NON avvolto in <p> (rompeva markup ricco/p annidati);
     badgeType in whitelist, categoria testuale invece di badge identici. --}}
@php($badgeClass = in_array($badgeType, ['ok', 'warn', 'danger', 'info'], true) ? $badgeType : 'info')
<article class="card">
    @if($badge)<p class="card-cat">{{ $badge }}</p>@endif
    <h3>{{ $title }}</h3>
    <div>{{ $slot }}</div>
</article>
