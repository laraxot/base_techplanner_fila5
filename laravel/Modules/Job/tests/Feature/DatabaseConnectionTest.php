<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

test('database connection works', function () {
    // Simple test to verify database connection
    expect(DB::connection())->not->toBeNull();
    expect(DB::connection()->getPdo())->not->toBeNull();
});

test('can create a simple database record without model', function () {
    // Test direct database insert without using Eloquent models.
    // L'email e' unica per esecuzione: il file sqlite e' condiviso con le altre
    // suite e con run precedenti, e un residuo farebbe fallire il vincolo UNIQUE.
    $email = 'test-'.Str::uuid()->toString().'@example.com';

    $result = DB::table('users')->insert([
        // users.id è varchar NOT NULL (HasUuids su BaseUser): senza id l'insert
        // fallisce con "NOT NULL constraint failed: users.id".
        'id' => (string) Str::uuid(),
        'name' => 'Test User',
        'email' => $email,
        'password' => 'password123',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect($result)->toBeTrue();

    $user = DB::table('users')->where('email', $email)->first();
    expect($user)->not->toBeNull();
    expect($user?->name)->toBe('Test User');
});
