<?php

declare(strict_types=1);

?>
{{--
    Punto di partenza per la distanza dei clienti. Etichette visibili col field-wrapper di Filament e campi vuoti
    finche' non c'e' un punto salvato: prima mostrava «0» e «0» senza etichetta (BO-16).
--}}
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('techplanner::coordinates_widget.sections.title.title') }}
        </x-slot>

        <x-slot name="description">
            {{ __('techplanner::coordinates_widget.sections.title.description') }}
        </x-slot>

        <form wire:submit="updateCoordinates" class="flex flex-col gap-y-4">
            <div class="grid grid-cols-2 gap-4">
                @foreach (['latitude', 'longitude'] as $coordinate)
                    <x-filament-forms::field-wrapper
                        :id="'coordinates-'.$coordinate"
                        :label="__('techplanner::coordinates_widget.fields.'.$coordinate.'.label')"
                        :has-errors="false"
                    >
                        <x-filament::input.wrapper>
                            <x-filament::input
                                :id="'coordinates-'.$coordinate"
                                type="number"
                                inputmode="decimal"
                                step="0.000001"
                                wire:model="{{ $coordinate }}"
                                :placeholder="__('techplanner::coordinates_widget.fields.'.$coordinate.'.placeholder')"
                            />
                        </x-filament::input.wrapper>
                    </x-filament-forms::field-wrapper>
                @endforeach
            </div>

            <x-filament::button type="submit" class="w-full">
                {{ __('techplanner::coordinates_widget.actions.update_button.label') }}
            </x-filament::button>
        </form>
    </x-filament::section>
</x-filament-widgets::widget>
