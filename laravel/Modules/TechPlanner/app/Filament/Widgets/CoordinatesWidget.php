<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Widgets;

use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use Modules\Xot\Actions\Cast\SafeFloatCastAction;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class CoordinatesWidget extends XotBaseWidget
{
    public function __construct()
    {
        /** @var view-string $view */
        $view = 'techplanner::filament.widgets.coordinates-widget';
        $this->view = $view;

        parent::__construct();
    }

    /** Vuota finche' non c'e' un punto di partenza salvato: prima valeva «0», un punto nel golfo di Guinea (BO-16). */
    public ?string $latitude = null;

    public ?string $longitude = null;

    /**
     * @return array<int, Component>
     */
    public function getFormSchema(): array
    {
        return [];
    }

    public function mount(): void
    {
        $this->latitude = self::storedCoordinate('user_latitude');
        $this->longitude = self::storedCoordinate('user_longitude');
    }

    /** Coordinata salvata in sessione o nel cookie, null se non c'e' o non e' un numero. */
    private static function storedCoordinate(string $key): ?string
    {
        $value = Session::get($key, Cookie::get($key));

        return is_numeric($value) ? (string) app(SafeFloatCastAction::class)->execute($value) : null;
    }

    public function updateCoordinates(): void
    {
        if (! $this->coordinatesAreValid()) {
            Notification::make()
                ->danger()
                ->title(__('techplanner::coordinates_widget.notifications.invalid.title'))
                ->body(__('techplanner::coordinates_widget.notifications.invalid.body'))
                ->send();

            return;
        }

        $latitude = (float) $this->latitude;
        $longitude = (float) $this->longitude;
        Session::put('user_latitude', $latitude);
        Session::put('user_longitude', $longitude);

        Cookie::queue('user_latitude', (string) $latitude, 60 * 24 * 30); // 30 days
        Cookie::queue('user_longitude', (string) $longitude, 60 * 24 * 30);

        $this->dispatch('coordinates-updated');

        // Livewire propaga l'evento a tutti i componenti: ListClients lo riceve
        // via #[On('sort-by-distance')] e riapplica la query con withDistance().
        $this->dispatch('sort-by-distance');

        Notification::make()
            ->success()
            ->title(__('techplanner::coordinates_widget.notifications.updated.title'))
            ->body(__('techplanner::coordinates_widget.notifications.updated.body'))
            ->send();
    }

    private function coordinatesAreValid(): bool
    {
        return is_numeric($this->latitude) && is_numeric($this->longitude)
            && is_finite((float) $this->latitude) && is_finite((float) $this->longitude)
            && (float) $this->latitude >= -90.0 && (float) $this->latitude <= 90.0
            && (float) $this->longitude >= -180.0 && (float) $this->longitude <= 180.0;
    }

    #[On('coordinates-updated')]
    public function refreshCoordinates(): void
    {
        $this->mount();
    }
}
