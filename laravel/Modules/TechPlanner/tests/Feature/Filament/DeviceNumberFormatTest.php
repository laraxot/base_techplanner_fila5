<?php

declare(strict_types=1);

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\TechPlanner\Filament\Resources\DeviceResource\Pages\ListDevices;
use Modules\TechPlanner\Filament\Resources\DeviceResource\Schemas\DeviceInfolist;
use Modules\TechPlanner\Filament\Resources\DeviceResource\Tables\DevicesTable;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * BO-15 (audit back office, issue #448): kV e mA sono decimal(5,2) e la tabella li mostrava grezzi dal database
 * («84.00», «7.50»). In italiano il separatore decimale e' la virgola e gli zeri finali non dicono nulla.
 */

function deviceNumberColumn(string $name): TextColumn
{
    $column = (new DevicesTable())->getTableColumns()[$name];
    if (! $column instanceof TextColumn) {
        throw new RuntimeException("{$name} deve essere una TextColumn");
    }

    return $column->table(Table::make(new ListDevices()));
}

it('mostra kV e mA nella tabella con la virgola decimale e senza zeri finali', function (string $name, string $raw, string $expected): void {
    app()->setLocale('it');
    config(['app.locale' => 'it']);

    expect(deviceNumberColumn($name)->formatState($raw))->toBe($expected);
})->with([
    'kV intero dal db' => ['kv', '84.00', '84'],
    'mA con un decimale' => ['ma', '7.50', '7,5'],
    'mA con due decimali' => ['ma', '12.25', '12,25'],
])->group('BO-15');

it('formatta kV e mA anche nel dettaglio dell\'apparecchio', function (): void {
    config(['app.locale' => 'it']);
    $section = (new DeviceInfolist())->getInfolistSchema()['device_information'];
    if (! $section instanceof Section) {
        throw new RuntimeException('device_information deve essere una Section');
    }

    $children = $section->getDefaultChildComponents();
    if (! is_array($children)) {
        throw new RuntimeException('device_information deve avere componenti, non uno schema');
    }

    $formatted = [];
    foreach ($children as $entry) {
        if ($entry instanceof TextEntry && in_array($entry->getName(), ['kv', 'ma'], true)) {
            $state = $entry->container(Schema::make())->formatState('84.50');
            $formatted[$entry->getName()] = is_string($state) ? $state : null;
        }
    }

    expect($formatted)->toBe(['kv' => '84,5', 'ma' => '84,5']);
})->group('BO-15');
