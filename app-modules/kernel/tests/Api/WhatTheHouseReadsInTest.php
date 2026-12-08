<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function array_map;
use function expect;
use function implode;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Kernel\Api\WhatTheHouseReadsIn;
use Tests\Support\TheWordCarriedOut;

/** Which arm an answer takes, as a word. Named for this file. */
function whichArmTheHouseTook(WhatTheHouseReadsIn $answer): string
{
    return $answer->either(
        told: static fn(TheHousesSubtitleLanguages $languages): TheWordCarriedOut => new TheWordCarriedOut(implode(' ', array_map(static fn(Language $language): string => $language->value, iterator_to_array($languages, preserve_keys: false)))),
        refused: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

it('hands on the languages the house named, or what stood in the way', function (): void {
    expect(whichArmTheHouseTook(WhatTheHouseReadsIn::told(TheHousesSubtitleLanguages::named('Dutch', 'English'))))->toBe('nl en')
        ->and(whichArmTheHouseTook(WhatTheHouseReadsIn::refused(Obstacle::of(KindOfObstacle::StackDidNotAnswer))))->toBe(KindOfObstacle::StackDidNotAnswer->value);
});
