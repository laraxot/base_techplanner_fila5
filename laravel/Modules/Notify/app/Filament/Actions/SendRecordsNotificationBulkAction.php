<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Actions;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Actions\SendRecordsNotificationAction;
use Modules\Notify\Filament\Forms\Components\ChannelCheckboxList;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Xot\Filament\Tables\Actions\XotBaseBulkAction;

/**
 * Invia una notifica ai record selezionati, tranne quelli scelti nel campo «Escludi» del modale.
 *
 * Filament azzera la selezione a ogni ricerca o filtro: dopo «seleziona tutti» non si può cercare un record
 * per togliergli la spunta. L'esclusione nel modale copre «tutti tranne …» (story Notify 0057).
 */
class SendRecordsNotificationBulkAction extends XotBaseBulkAction
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('notify::actions.send_notification_bulk.label'))
            ->icon('heroicon-o-envelope')
            ->color('primary')
            ->action(function (EloquentCollection $records, array $data): void {
                /** @var EloquentCollection<int, Model> $records */
                /** @var array<string, mixed> $data */
                $mailTemplateSlugRaw = $data['mail_template_slug'] ?? '';
                $mailTemplateSlug = is_scalar($mailTemplateSlugRaw) ? (string) $mailTemplateSlugRaw : '';
                /** @var array<int, string> $channels */
                $channels = (array) $data['channels'];
                $recipients = self::withoutExcludedRecords($records, $data['excluded_record_ids'] ?? null);
                app(SendRecordsNotificationAction::class)->execute($recipients, $mailTemplateSlug, $channels);
            })
            ->schema([
                'mail_template_slug' => MailTemplateSelect::make('mail_template_slug'),
                'channels' => ChannelCheckboxList::make('channels'),
                'excluded_record_ids' => Select::make('excluded_record_ids')
                    ->label(__('notify::actions.send_notification_bulk.form.excluded_records.label'))
                    ->placeholder(__('notify::actions.send_notification_bulk.form.excluded_records.placeholder'))
                    ->multiple()
                    ->searchable()
                    ->live()
                    ->options(fn (): array => $this->getExcludableRecordOptions())
                    ->helperText(fn (Get $get): string => __('notify::actions.send_notification_bulk.form.excluded_records.helper_text', [
                        'count' => $this->getSelectedRecordsQuery()->count() - count((array) $get('excluded_record_ids')),
                        'total' => $this->getSelectedRecordsQuery()->count(),
                    ]))])
            ->deselectRecordsAfterCompletion();
    }

    /**
     * @param  EloquentCollection<int, Model>  $records
     * @return EloquentCollection<int, Model>
     */
    public static function withoutExcludedRecords(EloquentCollection $records, mixed $excludedKeys): EloquentCollection
    {
        $keys = array_values(array_filter((array) $excludedKeys, is_scalar(...)));

        return $keys === [] ? $records : $records->except($keys)->values();
    }

    /**
     * Opzioni «#chiave · titolo» dei record selezionati: cercabili per numero o per nome.
     *
     * @return array<string, string>
     */
    private function getExcludableRecordOptions(): array
    {
        $options = [];
        foreach ($this->getSelectedRecords() as $record) {
            if (! $record instanceof Model || ! is_scalar($record->getKey())) {
                continue;
            }
            $key = (string) $record->getKey();
            $title = $this->getRecordTitle($record);
            $options[$key] = '#'.$key.(filled($title) ? ' · '.$title : '');
        }

        return $options;
    }
}
