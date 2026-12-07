<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;

it('keeps each language the house names in its order, and leaves out a name no language has', function (): void {
    $languages = TheHousesSubtitleLanguages::named('English', 'Klingon', 'Twi', 'dutch');

    expect(iterator_to_array($languages, preserve_keys: false))->toBe([Language::English, Language::Twi]);
});

it('offers nothing where the house names nothing', function (): void {
    expect(iterator_to_array(TheHousesSubtitleLanguages::named(), preserve_keys: false))->toBe([]);
});
