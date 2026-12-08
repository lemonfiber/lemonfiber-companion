<?php

declare(strict_types=1);

namespace Tests\Support\Fakes;

use Modules\Kernel\Api\ListingSubtitleLanguages;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Kernel\Api\WhatTheHouseReadsIn;

/**
 * A house where a test says which subtitle languages it names, or what stood in the way of asking.
 */
final readonly class AHouseThatNamesItsLanguages implements ListingSubtitleLanguages
{
    private function __construct(private WhatTheHouseReadsIn $answer) {}

    public static function naming(string ...$names): self
    {
        return new self(WhatTheHouseReadsIn::told(TheHousesSubtitleLanguages::named(...$names)));
    }

    public static function met(Obstacle $why): self
    {
        return new self(WhatTheHouseReadsIn::refused($why));
    }

    public function subtitleLanguagesOf(Stack $stack, Session $session): WhatTheHouseReadsIn
    {
        return $this->answer;
    }
}
