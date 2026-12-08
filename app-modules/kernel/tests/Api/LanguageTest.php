<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function array_map;
use function array_unique;
use function expect;
use function it;

use Modules\Kernel\Api\Language;

it('is every ISO 639-1 language, each kept by a two-letter code and named in English as no other is', function (): void {
    $names = array_map(static fn(Language $language): string => $language->englishName(), Language::cases());

    expect(Language::cases())->toHaveCount(183)
        ->and(array_unique($names))->toHaveCount(183);

    foreach (Language::cases() as $language) {
        expect($language->value)->toMatch('/\A[a-z]{2}\z/');
    }
});

it('names a language in English as the Unicode CLDR names it', function (): void {
    expect(Language::Dutch->englishName())->toBe('Dutch')
        ->and(Language::from('tw')->englishName())->toBe('Twi')
        ->and(Language::from('ak')->englishName())->toBe('Akan')
        ->and(Language::from('nb')->englishName())->toBe('Norwegian Bokmål');
});
