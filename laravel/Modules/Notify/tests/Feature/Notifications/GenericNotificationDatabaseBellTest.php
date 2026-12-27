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

it('scrive il payload database nel formato delle notifiche Filament', function (): void {
    $payload = bellReminder()->toDatabase(new stdClass());

    expect($payload)
        ->toHaveKey('format', 'filament')
        ->toHaveKey('title', 'Controlli in scadenza')
        ->toHaveKey('duration', 'persistent')
        ->and($payload['body'])->toContain('3 controlli entro il 31/01/2027<br />')
        ->and($payload['actions'])->toHaveCount(1)
        ->and($payload['actions'][0]['url'])->toBe('https://example.test/techplanner/admin/controls')
        ->and($payload['actions'][0]['label'])->toBe('Apri i controlli');
})->group('BO-14');

it('mantiene le chiavi storiche message, data e created_at', function (): void {
    $payload = bellReminder()->toDatabase(new stdClass());

    expect($payload)->toHaveKeys(['message', 'data', 'created_at'])
        ->and($payload['message'])->toBe("3 controlli entro il 31/01/2027\n- annual: 3")
        ->and($payload['data']['action_text'])->toBe('Apri i controlli');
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

    $notification = FilamentNotification::fromDatabase($row);

    expect($notification->getTitle())->toBe('Controlli in scadenza')
        ->and($notification->getActions())->toHaveCount(1);
})->group('BO-14');
