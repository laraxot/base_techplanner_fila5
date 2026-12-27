<?php

declare(strict_types=1);

use Modules\Notify\Enums\ContactTypeEnum;
use Modules\Notify\Tests\TestCase;

uses(TestCase::class);

/*
 * BO-16 (audit back office, issue #448): le celle di Filament sono nowrap e le email lunghe della colonna «Contatto»
 * uscivano dalla tabella. Le email vanno a capo dove serve, i numeri di telefono restano interi.
 */

it('manda a capo le email e tiene interi i numeri di telefono', function (): void {
    $record = new stdClass();
    foreach (ContactTypeEnum::cases() as $case) {
        $record->{$case->value} = null;
    }
    $record->{ContactTypeEnum::PHONE->value} = '0444 000 808';
    $record->{ContactTypeEnum::EMAIL->value} = 'segreteria@studioodontoiatricocolliberici.example.test';

    $html = view('notify::filament.tables.columns.contact', [
        'getRecord' => static fn (): stdClass => $record,
        'contact_types' => ContactTypeEnum::cases(),
    ])->render();

    expect($html)->toContain('whitespace-normal')
        ->toMatch('/class="[^"]*break-all[^"]*">\s*segreteria@/')
        ->toMatch('/class="[^"]*whitespace-nowrap[^"]*">\s*0444 000 808/');
})->group('BO-16');
