<?php

declare(strict_types=1);

use Modules\Geo\Tests\LightTestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(LightTestCase::class);

/*
 * In JavaScript Number(null) vale 0 e Number.isFinite(0) è vero: con l'origine assente (null) la mappa dei clienti
 * metteva il marker «punto di partenza» a 0,0 nel golfo di Guinea e allargava la vista a mezzo mondo. L'origine si
 * disegna solo se latitudine e longitudine ci sono davvero.
 */
test('the base map draws the origin only when both coordinates are present', function (): void {
    $html = file_get_contents(dirname(__DIR__, 3).'/resources/views/filament/widgets/base-map.blade.php');

    Assert::assertStringNotContainsString('Number.isFinite(Number(origin.latitude))', $html);
    Assert::assertStringContainsString("const hasCoordinate = (value) => value !== null && value !== '' && Number.isFinite(Number(value));", $html);
    Assert::assertStringContainsString('if (hasCoordinate(origin.latitude) && hasCoordinate(origin.longitude)) {', $html);
});
