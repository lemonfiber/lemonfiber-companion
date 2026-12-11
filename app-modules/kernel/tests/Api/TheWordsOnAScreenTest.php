<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function array_map;
use function count;
use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\AWordInUse;
use Modules\Kernel\Api\TheWordsOnAScreen;
use Modules\Kernel\Api\WordsSayNothing;

it('names its words in a path, one to a line, and reads them back in the same order', function (): void {
    $words = TheWordsOnAScreen::named('plugin', 'download client');
    $read = TheWordsOnAScreen::fromThePath($words->namedInAPath());

    expect($words->namedInAPath())->toBe("plugin\ndownload client")
        ->and(array_map(static fn(AWordInUse $word): string => $word->said(), iterator_to_array($read, preserve_keys: false)))->toBe(['plugin', 'download client'])
        ->and(count($read))->toBe(2);
});

it('reads a path naming one word as that word alone', function (): void {
    expect(count(TheWordsOnAScreen::fromThePath('plugin')))->toBe(1);
});

it('refuses a path with a blank word in it', function (): void {
    expect(fn(): TheWordsOnAScreen => TheWordsOnAScreen::fromThePath("plugin\n "))->toThrow(WordsSayNothing::class);
});

it('refuses a screen naming no words', function (): void {
    expect(fn(): TheWordsOnAScreen => TheWordsOnAScreen::named())->toThrow(WordsSayNothing::class, '`words`');
});
