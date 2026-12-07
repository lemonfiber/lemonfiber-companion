<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;

use Modules\Kernel\Api\ReadIn;

it('is kept under none, or under the code of the language chosen', function (): void {
    $none = ReadIn::nothing();
    $twi = ReadIn::tryFrom('tw');

    expect($none->word())->toBe('none')
        ->and($none->isNothing())->toBeTrue()
        ->and($none->name())->toBeNull()
        ->and($twi?->word())->toBe('tw')
        ->and($twi?->isNothing())->toBeFalse()
        ->and($twi?->name())->toBe('Twi')
        ->and(ReadIn::tryFrom('none'))->toEqual($none);
});

it('reads a language by the English name the house gives it', function (): void {
    expect(ReadIn::named('Dutch')?->word())->toBe('nl')
        ->and(ReadIn::named('Akan')?->word())->toBe('ak')
        ->and(ReadIn::named('Klingon'))->toBeNull();
});

it('refuses a word that is neither none nor a language code', function (): void {
    expect(ReadIn::tryFrom('not a language'))->toBeNull()
        ->and(ReadIn::tryFrom('NL'))->toBeNull()
        ->and(ReadIn::tryFrom(''))->toBeNull();
});

it('is the same choice as another kept under the same word', function (): void {
    expect(ReadIn::nothing()->is(ReadIn::nothing()))->toBeTrue()
        ->and(ReadIn::named('Dutch')?->is(ReadIn::tryFrom('nl') ?? ReadIn::nothing()))->toBeTrue()
        ->and(ReadIn::named('Dutch')?->is(ReadIn::nothing()))->toBeFalse();
});
