<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\TheSigners;

it('keeps each key in the order named, and names one more last', function (): void {
    $first = ASigner::aKey('one');
    $second = ASigner::anIdentity('i', 's', 'r');
    $third = ASigner::aKey('three');
    $named = TheSigners::of($first, $second)->naming($third);

    expect(iterator_to_array($named, preserve_keys: false))->toBe([$first, $second, $third])
        ->and($named)->toHaveCount(3)
        ->and(TheSigners::of())->toHaveCount(0);
});

it('lets go of a key, and of nothing for one never named', function (): void {
    $first = ASigner::aKey('one');
    $second = ASigner::anIdentity('i', 's', 'r');
    $named = TheSigners::of($first, $second);

    expect(iterator_to_array($named->without(ASigner::aKey('one')), preserve_keys: false))->toBe([$second])
        ->and(iterator_to_array($named->without(ASigner::aKey('never')), preserve_keys: false))->toBe([$first, $second])
        ->and($named)->toHaveCount(2);
});
