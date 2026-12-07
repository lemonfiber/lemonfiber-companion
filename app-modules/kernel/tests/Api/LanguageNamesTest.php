<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function array_keys;
use function array_unique;
use function count;
use function expect;
use function it;

use Modules\Kernel\Api\LanguageNames;

it('names every ISO 639-1 language, each by a two-letter code and a name no other code has', function (): void {
    $names = LanguageNames::BY_CODE;

    expect($names)->toHaveCount(183)
        ->and(array_unique($names))->toHaveCount(count($names));

    foreach (array_keys($names) as $code) {
        expect($code)->toMatch('/\A[a-z]{2}\z/');
    }
});

it('names a language by its code and its code by its name, as the Unicode CLDR names it', function (): void {
    expect(LanguageNames::of('nl'))->toBe('Dutch')
        ->and(LanguageNames::of('tw'))->toBe('Twi')
        ->and(LanguageNames::of('ak'))->toBe('Akan')
        ->and(LanguageNames::codeOf('Norwegian Bokmål'))->toBe('nb')
        ->and(LanguageNames::codeOf('Twi'))->toBe('tw');

    foreach (LanguageNames::BY_CODE as $code => $name) {
        expect(LanguageNames::codeOf($name))->toBe($code);
    }
});

it('names nothing for a code or a name no language has', function (): void {
    expect(LanguageNames::of('xx'))->toBeNull()
        ->and(LanguageNames::of('NL'))->toBeNull()
        ->and(LanguageNames::of('none'))->toBeNull()
        ->and(LanguageNames::codeOf('Klingon'))->toBeNull()
        ->and(LanguageNames::codeOf('dutch'))->toBeNull();
});
