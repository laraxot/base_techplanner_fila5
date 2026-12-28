<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Actions\File\WriteFileAtomicallyAction;
use Modules\Xot\Tests\TestCase;

use function Safe\chmod;
use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\fileperms;
use function Safe\fopen;
use function Safe\stream_get_contents;
use function Safe\symlink;

uses(TestCase::class);

beforeEach(function (): void {
    $this->directory = sys_get_temp_dir().'/xot-atomic-'.uniqid('', true);
    File::makeDirectory($this->directory);
});

afterEach(fn () => File::deleteDirectory($this->directory));

it('never empties the file under someone who is reading it', function (): void {
    $file = $this->directory.'/data.json';
    file_put_contents($file, 'contenuto vecchio');
    $reader = fopen($file, 'r');

    app(WriteFileAtomicallyAction::class)->execute($file, 'nuovo');

    expect(stream_get_contents($reader))->toBe('contenuto vecchio')
        ->and(file_get_contents($file))->toBe('nuovo');
})->group('XOT-WRITE-ATOMIC-INV-1');

it('leaves no temporary file behind, also when the write fails', function (): void {
    app(WriteFileAtomicallyAction::class)->execute($this->directory.'/data.json', 'ok');
    // Una cartella non vuota al posto del file: `rename()` fallisce dopo la scrittura del temporaneo.
    File::makeDirectory($this->directory.'/occupied/child', recursive: true);

    expect(fn () => app(WriteFileAtomicallyAction::class)->execute($this->directory.'/occupied', 'no'))->toThrow(Exception::class)
        ->and(File::glob($this->directory.'/*.tmp'))->toBe([]);
})->group('XOT-WRITE-ATOMIC-INV-2');

it('keeps the permissions of the file and writes through a symlink', function (): void {
    $file = $this->directory.'/data.json';
    file_put_contents($file, 'a');
    chmod($file, 0o640);
    symlink($file, $this->directory.'/link.json');

    app(WriteFileAtomicallyAction::class)->execute($this->directory.'/link.json', 'b');

    expect(fileperms($file) & 0o777)->toBe(0o640)
        ->and(is_link($this->directory.'/link.json'))->toBeTrue()
        ->and(file_get_contents($file))->toBe('b');
})->group('XOT-WRITE-ATOMIC-INV-3');
