<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord as FilamentCreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Filament\Links\RecordAnchor;
use Modules\Xot\Filament\Resources\XotBaseResource;

abstract class XotBaseCreateRecord extends FilamentCreateRecord
{
    /**
     * Titolo dal file lang della risorsa (`<modulo>::<risorsa>.pages.create.title`), se tradotto.
     *
     * Filament compone «Nuovo :label» per ogni modello: in italiano il genere cambia («Nuova chiamata», non «Nuovo
     * Chiamata»), quindi ogni risorsa lo dichiara nel proprio file lang. Senza, resta il titolo di Filament.
     */
    public function getTitle(): string|Htmlable
    {
        $resource = static::getResource();
        $title = is_subclass_of($resource, XotBaseResource::class) ? $resource::getTranslatedText('pages.create.title') : null;

        return $title ?? parent::getTitle();
    }

    protected function getRecordReturnUrl(string $fallback): string
    {
        $record = $this->getRecord();
        $returnTo = request()->query(RecordAnchor::RETURN_TO_PARAMETER);
        $returnTo = is_string($returnTo) ? $returnTo : RecordAnchor::previousWithinResource($this->previousUrl, static::getResource()::getUrl('index'));

        if (! $record instanceof Model || (! is_int($record->getKey()) && ! is_string($record->getKey()))) {
            return $fallback;
        }

        $returnTo = RecordAnchor::resolveReturnTo($returnTo, $record->getKey());

        return $returnTo ?? $fallback;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getRecordReturnUrl(parent::getRedirectUrl());
    }

    /**
     * Get default form data.
     *
     * @return array<string, mixed>
     */
    protected function getDefaultFormData(): array
    {
        return [];
    }
}
