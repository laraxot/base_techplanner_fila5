<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * ADR Rating 0003 — porta unica getXlsFieldsForYear; GroupedByType = alias.
 */

it('RatingData espone getXlsFieldsForYear e criteriaToXlsFieldsByType', function (): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/app/Datas/RatingData.php');

    expect($source)->toContain('function getXlsFieldsForYear')
        ->and($source)->toContain('function criteriaToXlsFieldsByType')
        ->and($source)->toContain('function getXlsFieldsGroupedByType');
});

it('IR Resource chiama getXlsFieldsForYear non groupBy locale', function (): void {
    $source = file_get_contents(
        dirname(__DIR__, 3).'/IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php'
    );

    expect($source)->toContain('getXlsFieldsForYear')
        ->and($source)->toContain('GetAnnoFromAnnoValutatoreFiltersAction')
        ->and($source)->not->toContain('->groupBy(');
});
