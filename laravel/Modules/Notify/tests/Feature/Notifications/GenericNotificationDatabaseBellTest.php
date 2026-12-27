<?php

declare(strict_types=1);

use Filament\Notifications\Notification as FilamentNotification;
use Modules\Notify\Notifications\GenericNotification;
use Modules\Notify\Tests\TestCase;
use Modules\User\Models\User;

uses(TestCase::class);

/*
 * BO-14 (audit back office, issue #448): la campanella dei pannelli Filament legge solo le righe di `notifications`
 * con `data->format = filament`. I promemoria di GenericNotification (es. `techplanner:controls:expiring-reminder`)
 * devono quindi essere scritti in quel formato, senza perdere le chiavi storiche lette da altri.
 */

function bellReminder(): GenericNotification
{
    return new GenericNotification(
        'Controlli in scadenza',
        "3 controlli entro il 31/01/2027\n- annual: 3",
        ['database'],
        ['action_text' => 'Apri i controlli', 'action_url' => 'https://example.test/techplanner/admin/controls'],
    );
}

/**
 * @param  array<string, mixed>  $payload
 * @return array<array-key, mixed>
 */
function firstBellAction(array $payload): array
{
    $actions = $payload['actions'] ?? null;
    $first = is_array($actions) ? ($actions[0] ?? null) : null;
    if (! is_array($first)) {
        throw new RuntimeException('Il payload deve avere almeno un\'azione');
    }

    return $first;
}

it('scrive il payload database nel formato delle notifiche Filament', function (): void {
    $payload = bellReminder()->toDatabase(new stdClass());

    expect($payload)
        ->toHaveKey('format', 'filament')
        ->toHaveKey('title', 'Controlli in scadenza')
        ->toHaveKey('duration', 'persistent')
        ->and($payload['body'])->toContain('3 controlli entro il 31/01/2027<br />')
        ->and($payload['actions'])->toHaveCount(1)
        ->and(firstBellAction($payload))->toMatchArray([
            'url' => 'https://example.test/techplanner/admin/controls',
            'label' => 'Apri i controlli',
        ]);
})->group('BO-14');

it('mantiene le chiavi storiche message, data e created_at', function (): void {
    $payload = bellReminder()->toDatabase(new stdClass());

    expect($payload)->toHaveKeys(['message', 'data', 'created_at'])
        ->and($payload['message'])->toBe("3 controlli entro il 31/01/2027\n- annual: 3")
        ->and($payload['data'])->toMatchArray(['action_text' => 'Apri i controlli']);
})->group('BO-14');

it('senza azione non aggiunge pulsanti e il testo viene escapato', function (): void {
    $payload = (new GenericNotification('Avviso', '<script>x</script>', ['database']))->toDatabase(new stdClass());

    expect($payload['actions'])->toBe([])
        ->and($payload['body'])->not->toContain('<script>');
})->group('BO-14');

it('il promemoria salvato compare tra le notifiche lette dalla campanella', function (): void {
    $user = User::factory()->create();

    $user->notifyNow(bellReminder());

    $row = $user->notifications()->where('data->format', 'filament')->first();

    expect($row)->not->toBeNull();

    $data = $row?->getAttribute('data');
    if (! is_array($data)) {
        throw new RuntimeException('La notifica salvata deve avere data come array');
    }
    $notification = FilamentNotification::fromArray(array_combine(array_map(strval(...), array_keys($data)), $data));

    expect($notification->getTitle())->toBe('Controlli in scadenza')
        ->and($notification->getActions())->toHaveCount(1);
})->group('BO-14');
