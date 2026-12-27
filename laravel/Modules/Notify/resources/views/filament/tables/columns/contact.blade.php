<?php

declare(strict_types=1);
    $record = $getRecord();
?>
{{-- Le celle di Filament sono nowrap e le email lunghe uscivano dalla tabella (BO-16): le email vanno a capo dove
     serve (break-all), i numeri di telefono restano interi. --}}
<div class="flex flex-wrap gap-3 whitespace-normal">
    @foreach ($contact_types as $contact_type)
        @php
            $contact_value = $record->{$contact_type->value};
        @endphp

        @if ($contact_value)
       

            <div class="inline-flex min-w-0 items-start gap-1">

                {{-- Icona del contatto --}}
                <x-filament::icon 
                    :icon="$contact_type->getIcon()" 
                    class="h-5 w-5 shrink-0 text-gray-600"
                />

                {{-- Valore --}}
                <span @class(['min-w-0 text-sm font-medium', 'break-all' => str_contains((string) $contact_value, '@'), 'whitespace-nowrap' => ! str_contains((string) $contact_value, '@')])>
                    {{ $contact_value }}
                </span>
            </div>
           
        @endif
    @endforeach
</div>
