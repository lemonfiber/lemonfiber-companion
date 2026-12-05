<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * What one item's fetch came to: what it placed and did not find, that it was rehearsed, or that the finder did not answer, with why.
 */
final readonly class AFetch
{
    private function __construct(
        private ASubtitledItem $item,
        private HowAFetchWent $went,
        private WhatAFetchFound $found,
        private string $why,
    ) {}

    public static function fetched(ASubtitledItem $item, WhatAFetchFound $found): self
    {
        return new self($item, HowAFetchWent::Fetched, $found, '');
    }

    public static function rehearsed(ASubtitledItem $item): self
    {
        return new self($item, HowAFetchWent::Rehearsed, WhatAFetchFound::these(), '');
    }

    public static function unanswered(ASubtitledItem $item, string $why): self
    {
        return new self($item, HowAFetchWent::Unanswered, WhatAFetchFound::these(), $why);
    }

    public function item(): ASubtitledItem
    {
        return $this->item;
    }

    public function went(): HowAFetchWent
    {
        return $this->went;
    }

    public function found(): WhatAFetchFound
    {
        return $this->found;
    }

    /** Why the finder did not answer; empty otherwise. */
    public function why(): string
    {
        return $this->why;
    }
}
