<?php

declare(strict_types=1);

use Modules\Cms\Database\Factories\MenuFactory;
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

// Regressione MenuSeeder: la factory generava name/items, colonne assenti
// nello schema Sushi di Menu (title/parent_id) -> QueryException al seed.
test('MenuFactory definition usa solo colonne dello schema Menu', function (): void {
    $definition = (new MenuFactory())->definition();

    expect(array_keys($definition))->toBe(['title', 'parent_id'])
        ->and($definition['title'])->toBeString()->not->toBeEmpty();
});
